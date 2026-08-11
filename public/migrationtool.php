<?php
/**
 * DB Migration Tool
 * Migrate data between two MySQL databases with custom column mapping
 */

error_reporting(E_ALL);
ini_set('display_errors', 0);
set_time_limit(300);

session_start();

$response = ['success' => false, 'message' => ''];

// ─── AJAX Handler ───────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');

    $action = $_POST['action'];

    // Test connection
    if ($action === 'test_connection') {
        $side = $_POST['side']; // 'source' or 'target'
        $host = $_POST['host'];
        $user = $_POST['user'];
        $pass = $_POST['pass'];
        $db   = $_POST['db'];

        $conn = @new mysqli($host, $user, $pass, $db);
        if ($conn->connect_error) {
            echo json_encode(['success' => false, 'message' => $conn->connect_error]);
        } else {
            $_SESSION[$side] = compact('host', 'user', 'pass', 'db');
            echo json_encode(['success' => true, 'message' => 'Connected to ' . htmlspecialchars($db)]);
        }
        exit;
    }

    // Get tables
    if ($action === 'get_tables') {
        $side = $_POST['side'];
        $cfg  = $_SESSION[$side] ?? null;
        if (!$cfg) { echo json_encode(['success' => false, 'message' => 'Not connected']); exit; }

        $conn   = new mysqli($cfg['host'], $cfg['user'], $cfg['pass'], $cfg['db']);
        $result = $conn->query("SHOW TABLES");
        $tables = [];
        while ($row = $result->fetch_array()) $tables[] = $row[0];
        echo json_encode(['success' => true, 'tables' => $tables]);
        exit;
    }

    // Get columns
    if ($action === 'get_columns') {
        $side  = $_POST['side'];
        $table = $_POST['table'];
        $cfg   = $_SESSION[$side] ?? null;
        if (!$cfg) { echo json_encode(['success' => false, 'message' => 'Not connected']); exit; }

        $conn   = new mysqli($cfg['host'], $cfg['user'], $cfg['pass'], $cfg['db']);
        $result = $conn->query("DESCRIBE `" . $conn->real_escape_string($table) . "`");
        $cols   = [];
        while ($row = $result->fetch_assoc()) {
            $cols[] = ['name' => $row['Field'], 'type' => $row['Type'], 'null' => $row['Null'], 'key' => $row['Key']];
        }
        echo json_encode(['success' => true, 'columns' => $cols]);
        exit;
    }

    // Preview source data
    if ($action === 'preview') {
        $table = $_POST['table'];
        $cfg   = $_SESSION['source'] ?? null;
        if (!$cfg) { echo json_encode(['success' => false, 'message' => 'Source not connected']); exit; }

        $conn   = new mysqli($cfg['host'], $cfg['user'], $cfg['pass'], $cfg['db']);
        $result = $conn->query("SELECT * FROM `" . $conn->real_escape_string($table) . "` LIMIT 5");
        $rows   = [];
        while ($row = $result->fetch_assoc()) $rows[] = $row;
        echo json_encode(['success' => true, 'rows' => $rows]);
        exit;
    }

    // Run migration
    if ($action === 'migrate') {
        $sourceTable = $_POST['source_table'];
        $targetTable = $_POST['target_table'];
        $mapping     = json_decode($_POST['mapping'], true);
        $truncate    = $_POST['truncate'] === 'true';

        $srcCfg = $_SESSION['source'] ?? null;
        $tgtCfg = $_SESSION['target'] ?? null;

        if (!$srcCfg || !$tgtCfg) {
            echo json_encode(['success' => false, 'message' => 'Both DBs must be connected']);
            exit;
        }

        // Filter valid mappings
        $mapping = array_filter($mapping, fn($m) => !empty($m['source']) && !empty($m['target']));
        if (empty($mapping)) {
            echo json_encode(['success' => false, 'message' => 'No column mappings provided']);
            exit;
        }

        $errors = [];

        // Check if same host — use direct INSERT SELECT (fastest)
        $sameHost = ($srcCfg['host'] === $tgtCfg['host'] && $srcCfg['user'] === $tgtCfg['user']);

        if ($sameHost) {
            // Connect once with target credentials, access both DBs directly
            $conn = new mysqli($tgtCfg['host'], $tgtCfg['user'], $tgtCfg['pass']);
            $conn->set_charset('utf8mb4');

            if ($conn->connect_error) {
                echo json_encode(['success' => false, 'message' => $conn->connect_error]);
                exit;
            }

            $srcDb  = $conn->real_escape_string($srcCfg['db']);
            $tgtDb  = $conn->real_escape_string($tgtCfg['db']);
            $srcTbl = $conn->real_escape_string($sourceTable);
            $tgtTbl = $conn->real_escape_string($targetTable);

            // Count
            $countRes  = $conn->query("SELECT COUNT(*) as cnt FROM `{$srcDb}`.`{$srcTbl}`");
            $totalRows = $countRes->fetch_assoc()['cnt'];

            // Build column lists
            $targetCols = implode(', ', array_map(fn($m) => "`{$m['target']}`", $mapping));
            $sourceCols = implode(', ', array_map(fn($m) => "`{$m['source']}`", $mapping));

            $conn->query("SET FOREIGN_KEY_CHECKS=0");

            if ($truncate) {
                $conn->query("TRUNCATE TABLE `{$tgtDb}`.`{$tgtTbl}`");
            }

            // Single query — instant for any size
            $sql = "INSERT INTO `{$tgtDb}`.`{$tgtTbl}` ({$targetCols})
                    SELECT {$sourceCols} FROM `{$srcDb}`.`{$srcTbl}`";

            $inserted = 0;
            if (!$conn->query($sql)) {
                $errors[] = $conn->error;
            } else {
                $inserted = $conn->affected_rows;
            }

            $conn->query("SET FOREIGN_KEY_CHECKS=1");

        } else {
            // Different hosts — fetch and insert in batches
            $src = new mysqli($srcCfg['host'], $srcCfg['user'], $srcCfg['pass'], $srcCfg['db']);
            $tgt = new mysqli($tgtCfg['host'], $tgtCfg['user'], $tgtCfg['pass'], $tgtCfg['db']);
            $src->set_charset('utf8mb4');
            $tgt->set_charset('utf8mb4');

            $sourceCols = implode(', ', array_map(fn($m) => "`{$m['source']}`", $mapping));
            $targetCols = implode(', ', array_map(fn($m) => "`{$m['target']}`", $mapping));

            $countRes  = $src->query("SELECT COUNT(*) as cnt FROM `" . $src->real_escape_string($sourceTable) . "`");
            $totalRows = $countRes->fetch_assoc()['cnt'];

            $tgt->query("SET FOREIGN_KEY_CHECKS=0");
            if ($truncate) $tgt->query("TRUNCATE TABLE `" . $tgt->real_escape_string($targetTable) . "`");

            $offset = 0; $inserted = 0; $batchSize = 500;
            while ($offset < $totalRows) {
                $result = $src->query("SELECT $sourceCols FROM `" . $src->real_escape_string($sourceTable) . "` LIMIT $batchSize OFFSET $offset");
                $rows = [];
                while ($row = $result->fetch_array(MYSQLI_NUM)) $rows[] = $row;
                if (empty($rows)) break;

                $values = [];
                foreach ($rows as $row) {
                    $escaped = array_map(fn($v) => $v === null ? 'NULL' : "'" . $tgt->real_escape_string($v) . "'", $row);
                    $values[] = '(' . implode(', ', $escaped) . ')';
                }
                $sql = "INSERT INTO `" . $tgt->real_escape_string($targetTable) . "` ($targetCols) VALUES " . implode(',', $values);
                if (!$tgt->query($sql)) {
                    $errors[] = "Batch at offset $offset: " . $tgt->error;
                } else {
                    $inserted += count($rows);
                }
                $offset += $batchSize;
            }
            $tgt->query("SET FOREIGN_KEY_CHECKS=1");
        }

        echo json_encode([
            'success'  => true,
            'total'    => $totalRows,
            'inserted' => $inserted,
            'errors'   => $errors,
            'message'  => "Migration complete: $inserted / $totalRows rows inserted."
        ]);
        exit;
    }

    echo json_encode(['success' => false, 'message' => 'Unknown action']);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>DB Migration Tool</title>
<link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600;700&family=Syne:wght@400;600;800&display=swap" rel="stylesheet">
<style>
  :root {
    --bg: #0a0c10;
    --surface: #111318;
    --surface2: #181c24;
    --border: #252a36;
    --accent: #00e5a0;
    --accent2: #7c6fef;
    --danger: #ff4d6a;
    --warn: #ffb347;
    --text: #e8eaf0;
    --muted: #5a6070;
    --source: #00b4d8;
    --target: #f72585;
  }
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body {
    background: var(--bg);
    color: var(--text);
    font-family: 'Syne', sans-serif;
    min-height: 100vh;
  }
  code, .mono { font-family: 'JetBrains Mono', monospace; }

  /* Header */
  .header {
    background: linear-gradient(135deg, #0d1117 0%, #111827 100%);
    border-bottom: 1px solid var(--border);
    padding: 20px 32px;
    display: flex;
    align-items: center;
    gap: 16px;
  }
  .header-icon {
    width: 40px; height: 40px;
    background: linear-gradient(135deg, var(--accent), var(--accent2));
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 20px;
  }
  .header h1 { font-size: 22px; font-weight: 800; letter-spacing: -0.5px; }
  .header p { font-size: 13px; color: var(--muted); margin-top: 2px; }

  /* Steps */
  .steps {
    display: flex;
    gap: 0;
    padding: 0 32px;
    border-bottom: 1px solid var(--border);
    background: var(--surface);
    overflow-x: auto;
  }
  .step-tab {
    padding: 14px 20px;
    font-size: 13px;
    font-weight: 600;
    color: var(--muted);
    border-bottom: 2px solid transparent;
    cursor: pointer;
    white-space: nowrap;
    transition: all .2s;
    display: flex; align-items: center; gap: 8px;
  }
  .step-tab.active { color: var(--accent); border-bottom-color: var(--accent); }
  .step-tab.done { color: var(--text); }
  .step-num {
    width: 20px; height: 20px;
    border-radius: 50%;
    background: var(--border);
    display: flex; align-items: center; justify-content: center;
    font-size: 11px;
    font-family: 'JetBrains Mono', monospace;
  }
  .step-tab.active .step-num { background: var(--accent); color: #000; }
  .step-tab.done .step-num { background: var(--accent2); }

  /* Main */
  .main { padding: 28px 32px; max-width: 1200px; }

  /* Panels */
  .panel {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 12px;
    padding: 22px;
    margin-bottom: 20px;
  }
  .panel-title {
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
    color: var(--muted);
    margin-bottom: 16px;
    display: flex; align-items: center; gap: 8px;
  }
  .badge {
    padding: 2px 8px; border-radius: 4px;
    font-size: 11px; font-weight: 700;
  }
  .badge-source { background: rgba(0,180,216,.15); color: var(--source); }
  .badge-target { background: rgba(247,37,133,.15); color: var(--target); }

  /* Grid */
  .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }

  /* Form */
  .form-group { margin-bottom: 14px; }
  label { display: block; font-size: 12px; font-weight: 600; color: var(--muted); margin-bottom: 6px; letter-spacing: .5px; }
  input, select {
    width: 100%;
    background: var(--surface2);
    border: 1px solid var(--border);
    border-radius: 8px;
    padding: 10px 14px;
    color: var(--text);
    font-family: 'JetBrains Mono', monospace;
    font-size: 13px;
    transition: border .2s;
    outline: none;
  }
  input:focus, select:focus { border-color: var(--accent); }
  select option { background: var(--surface2); }

  /* Buttons */
  .btn {
    display: inline-flex; align-items: center; gap: 8px;
    padding: 10px 20px;
    border-radius: 8px;
    border: none;
    font-family: 'Syne', sans-serif;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    transition: all .2s;
    text-transform: uppercase;
    letter-spacing: .5px;
  }
  .btn-primary { background: var(--accent); color: #000; }
  .btn-primary:hover { background: #00ffb3; transform: translateY(-1px); }
  .btn-secondary { background: var(--surface2); color: var(--text); border: 1px solid var(--border); }
  .btn-secondary:hover { border-color: var(--accent); color: var(--accent); }
  .btn-danger { background: var(--danger); color: #fff; }
  .btn-danger:hover { background: #ff2244; }
  .btn-sm { padding: 6px 12px; font-size: 11px; }
  .btn:disabled { opacity: 0.4; cursor: not-allowed; transform: none !important; }

  /* Status */
  .status {
    display: flex; align-items: center; gap: 8px;
    padding: 10px 14px;
    border-radius: 8px;
    font-size: 13px;
    font-family: 'JetBrains Mono', monospace;
    margin-top: 12px;
  }
  .status-dot { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }
  .status.success { background: rgba(0,229,160,.1); border: 1px solid rgba(0,229,160,.3); }
  .status.success .status-dot { background: var(--accent); }
  .status.error { background: rgba(255,77,106,.1); border: 1px solid rgba(255,77,106,.3); }
  .status.error .status-dot { background: var(--danger); }
  .status.info { background: rgba(124,111,239,.1); border: 1px solid rgba(124,111,239,.3); }
  .status.info .status-dot { background: var(--accent2); }

  /* Mapping table */
  .mapping-table { width: 100%; border-collapse: collapse; }
  .mapping-table th {
    padding: 10px 14px;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
    text-align: left;
    border-bottom: 1px solid var(--border);
    color: var(--muted);
  }
  .mapping-table td { padding: 8px 14px; border-bottom: 1px solid rgba(255,255,255,.03); }
  .mapping-table tr:hover td { background: var(--surface2); }
  .mapping-row select { padding: 7px 10px; }
  .col-type { font-size: 11px; color: var(--muted); font-family: 'JetBrains Mono', monospace; }
  .col-key { font-size: 10px; padding: 1px 5px; border-radius: 3px; background: rgba(124,111,239,.2); color: var(--accent2); }
  .arrow { color: var(--muted); text-align: center; font-size: 16px; }

  /* Progress */
  .progress-bar { background: var(--border); border-radius: 999px; height: 8px; overflow: hidden; margin: 12px 0; }
  .progress-fill { height: 100%; background: linear-gradient(90deg, var(--accent), var(--accent2)); border-radius: 999px; transition: width .5s ease; width: 0%; }

  /* Log */
  .log {
    background: var(--surface2);
    border: 1px solid var(--border);
    border-radius: 8px;
    padding: 14px;
    font-family: 'JetBrains Mono', monospace;
    font-size: 12px;
    max-height: 200px;
    overflow-y: auto;
    line-height: 1.8;
  }
  .log-line { display: flex; gap: 10px; }
  .log-time { color: var(--muted); flex-shrink: 0; }
  .log-ok { color: var(--accent); }
  .log-err { color: var(--danger); }
  .log-info { color: var(--accent2); }

  /* Preview table */
  .preview-wrap { overflow-x: auto; margin-top: 12px; }
  .preview-table { width: 100%; border-collapse: collapse; font-size: 12px; font-family: 'JetBrains Mono', monospace; }
  .preview-table th { background: var(--surface2); padding: 8px 12px; text-align: left; color: var(--muted); border-bottom: 1px solid var(--border); }
  .preview-table td { padding: 7px 12px; border-bottom: 1px solid rgba(255,255,255,.03); max-width: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }

  /* Result card */
  .result-card {
    border-radius: 12px;
    padding: 24px;
    text-align: center;
    margin-top: 20px;
  }
  .result-card.success { background: rgba(0,229,160,.07); border: 1px solid rgba(0,229,160,.3); }
  .result-card.partial { background: rgba(255,179,71,.07); border: 1px solid rgba(255,179,71,.3); }
  .result-num { font-size: 48px; font-weight: 800; font-family: 'JetBrains Mono', monospace; }
  .result-label { font-size: 13px; color: var(--muted); margin-top: 4px; }

  .hidden { display: none !important; }
  .flex { display: flex; }
  .gap-2 { gap: 8px; }
  .mt-2 { margin-top: 8px; }
  .mt-3 { margin-top: 12px; }

  /* Step sections */
  .step-section { display: none; }
  .step-section.active { display: block; }

  /* Options row */
  .options-row { display: flex; align-items: center; gap: 16px; flex-wrap: wrap; }
  .checkbox-label { display: flex; align-items: center; gap: 8px; font-size: 13px; cursor: pointer; }
  .checkbox-label input[type=checkbox] { width: 16px; height: 16px; accent-color: var(--accent); cursor: pointer; }
</style>
</head>
<body>

<div class="header">
  <div class="header-icon">⇄</div>
  <div>
    <h1>DB Migration Tool</h1>
    <p>MySQL → MySQL · Column Mapping · Batch Insert · Safe Migration</p>
  </div>
</div>

<div class="steps">
  <div class="step-tab active" onclick="goStep(1)" id="tab-1"><span class="step-num">1</span> Connect DBs</div>
  <div class="step-tab" onclick="goStep(2)" id="tab-2"><span class="step-num">2</span> Select Tables</div>
  <div class="step-tab" onclick="goStep(3)" id="tab-3"><span class="step-num">3</span> Map Columns</div>
  <div class="step-tab" onclick="goStep(4)" id="tab-4"><span class="step-num">4</span> Run Migration</div>
</div>

<div class="main">

  <!-- STEP 1: Connect -->
  <div class="step-section active" id="step-1">
    <div class="grid-2">
      <!-- Source -->
      <div class="panel">
        <div class="panel-title"><span class="badge badge-source">SOURCE</span> Database Connection</div>
        <div class="form-group"><label>HOST</label><input id="src-host" value="localhost" placeholder="localhost or IP"></div>
        <div class="form-group"><label>USERNAME</label><input id="src-user" placeholder="db_user"></div>
        <div class="form-group"><label>PASSWORD</label><input id="src-pass" type="password" placeholder="••••••••"></div>
        <div class="form-group"><label>DATABASE NAME</label><input id="src-db" placeholder="source_database"></div>
        <button class="btn btn-secondary" onclick="testConnection('source')">⚡ Test & Connect</button>
        <div id="src-status" class="hidden"></div>
      </div>
      <!-- Target -->
      <div class="panel">
        <div class="panel-title"><span class="badge badge-target">TARGET</span> Database Connection</div>
        <div class="form-group"><label>HOST</label><input id="tgt-host" value="localhost" placeholder="localhost or IP"></div>
        <div class="form-group"><label>USERNAME</label><input id="tgt-user" placeholder="db_user"></div>
        <div class="form-group"><label>PASSWORD</label><input id="tgt-pass" type="password" placeholder="••••••••"></div>
        <div class="form-group"><label>DATABASE NAME</label><input id="tgt-db" placeholder="target_database"></div>
        <button class="btn btn-secondary" onclick="testConnection('target')">⚡ Test & Connect</button>
        <div id="tgt-status" class="hidden"></div>
      </div>
    </div>
    <button class="btn btn-primary" id="btn-step1-next" onclick="goStep(2)" disabled>Next: Select Tables →</button>
  </div>

  <!-- STEP 2: Tables -->
  <div class="step-section" id="step-2">
    <div class="grid-2">
      <div class="panel">
        <div class="panel-title"><span class="badge badge-source">SOURCE</span> Select Table</div>
        <div class="form-group">
          <label>TABLE</label>
          <select id="src-table" onchange="onSourceTableChange()">
            <option value="">— Select table —</option>
          </select>
        </div>
        <div id="src-preview" class="hidden">
          <div class="panel-title mt-3">Preview (first 5 rows)</div>
          <div class="preview-wrap"><table class="preview-table" id="src-preview-table"></table></div>
        </div>
      </div>
      <div class="panel">
        <div class="panel-title"><span class="badge badge-target">TARGET</span> Select Table</div>
        <div class="form-group">
          <label>TABLE</label>
          <select id="tgt-table">
            <option value="">— Select table —</option>
          </select>
        </div>
      </div>
    </div>
    <div class="flex gap-2">
      <button class="btn btn-secondary" onclick="goStep(1)">← Back</button>
      <button class="btn btn-primary" id="btn-step2-next" onclick="loadColumns()" disabled>Next: Map Columns →</button>
    </div>
  </div>

  <!-- STEP 3: Map Columns -->
  <div class="step-section" id="step-3">
    <div class="panel">
      <div class="panel-title">Column Mapping &nbsp;
        <span style="color:var(--muted);font-size:12px;text-transform:none;letter-spacing:0">Map each SOURCE column to its TARGET column (or leave as "Skip")</span>
      </div>
      <div style="overflow-x:auto">
        <table class="mapping-table" id="mapping-table">
          <thead>
            <tr>
              <th><span class="badge badge-source">SOURCE</span> Column</th>
              <th>Type</th>
              <th class="arrow">→</th>
              <th><span class="badge badge-target">TARGET</span> Column</th>
              <th>Type</th>
            </tr>
          </thead>
          <tbody id="mapping-body"></tbody>
        </table>
      </div>
    </div>
    <div class="flex gap-2">
      <button class="btn btn-secondary" onclick="goStep(2)">← Back</button>
      <button class="btn btn-primary" onclick="goStep(4)">Next: Run Migration →</button>
    </div>
  </div>

  <!-- STEP 4: Run -->
  <div class="step-section" id="step-4">
    <div class="panel">
      <div class="panel-title">Migration Options</div>
      <div class="options-row">
        <label class="checkbox-label">
          <input type="checkbox" id="opt-truncate">
          Truncate target table before insert (clears existing data)
        </label>
        <label class="checkbox-label">
          <input type="checkbox" id="opt-fk" checked>
          Disable Foreign Key checks during migration
        </label>
      </div>
      <div class="status info mt-3" id="migration-summary">
        <span class="status-dot"></span>
        <span id="summary-text">Review your mapping then click Run Migration.</span>
      </div>
    </div>

    <!-- SQL Query Panel -->
    <div class="panel" id="sql-panel">
      <div class="panel-title" style="justify-content:space-between;display:flex;align-items:center">
        <span>📋 Generated SQL Query <span style="color:var(--muted);font-size:11px;text-transform:none;letter-spacing:0;font-weight:400">— Run this directly in MySQL/MariaDB terminal if migration button gets stuck</span></span>
        <button class="btn btn-sm btn-secondary" onclick="copySQL()">⎘ Copy</button>
      </div>
      <pre id="sql-output" style="background:var(--surface2);border:1px solid var(--border);border-radius:8px;padding:16px;font-family:'JetBrains Mono',monospace;font-size:12px;line-height:1.8;overflow-x:auto;white-space:pre-wrap;color:var(--accent);margin:0"></pre>
      <div id="copy-msg" class="hidden" style="margin-top:8px;font-size:12px;color:var(--accent)">✓ Copied to clipboard!</div>
    </div>

    <div class="panel" id="progress-panel" style="display:none">
      <div class="panel-title">Progress</div>
      <div class="progress-bar"><div class="progress-fill" id="progress-fill"></div></div>
      <div class="log" id="migration-log"></div>
    </div>

    <div id="result-card" class="hidden"></div>

    <div class="flex gap-2">
      <button class="btn btn-secondary" onclick="goStep(3)">← Back</button>
      <button class="btn btn-danger" id="btn-run" onclick="runMigration()">🚀 Run Migration</button>
    </div>
  </div>

</div>

<script>
let connected = { source: false, target: false };
let sourceCols = [], targetCols = [];
let currentStep = 1;

function goStep(n) {
  document.querySelectorAll('.step-section').forEach(s => s.classList.remove('active'));
  document.querySelectorAll('.step-tab').forEach(t => t.classList.remove('active'));
  document.getElementById('step-' + n).classList.add('active');
  document.getElementById('tab-' + n).classList.add('active');
  currentStep = n;
  if (n === 4) buildSummary();
}

function showStatus(id, type, msg) {
  const el = document.getElementById(id);
  el.className = 'status ' + type;
  el.innerHTML = `<span class="status-dot"></span><span>${msg}</span>`;
  el.classList.remove('hidden');
}

async function post(data) {
  const fd = new FormData();
  for (let k in data) fd.append(k, data[k]);
  const r = await fetch('', { method: 'POST', body: fd });
  return r.json();
}

async function testConnection(side) {
  const p = side === 'source' ? 'src' : 'tgt';
  const host = document.getElementById(p + '-host').value.trim();
  const user = document.getElementById(p + '-user').value.trim();
  const pass = document.getElementById(p + '-pass').value;
  const db   = document.getElementById(p + '-db').value.trim();

  showStatus(p + '-status', 'info', 'Connecting...');
  const res = await post({ action: 'test_connection', side, host, user, pass, db });

  if (res.success) {
    showStatus(p + '-status', 'success', '✓ ' + res.message);
    connected[side] = true;
    await loadTables(side);
  } else {
    showStatus(p + '-status', 'error', '✗ ' + res.message);
    connected[side] = false;
  }
  document.getElementById('btn-step1-next').disabled = !(connected.source && connected.target);
}

async function loadTables(side) {
  const res = await post({ action: 'get_tables', side });
  const sel = document.getElementById(side === 'source' ? 'src-table' : 'tgt-table');
  sel.innerHTML = '<option value="">— Select table —</option>';
  if (res.success) {
    res.tables.forEach(t => {
      const o = document.createElement('option');
      o.value = o.textContent = t;
      sel.appendChild(o);
    });
  }
  checkTableSelections();
}

function checkTableSelections() {
  const s = document.getElementById('src-table').value;
  const t = document.getElementById('tgt-table').value;
  document.getElementById('btn-step2-next').disabled = !(s && t);
}

document.getElementById('src-table').addEventListener('change', checkTableSelections);
document.getElementById('tgt-table').addEventListener('change', checkTableSelections);

async function onSourceTableChange() {
  const table = document.getElementById('src-table').value;
  checkTableSelections();
  if (!table) { document.getElementById('src-preview').classList.add('hidden'); return; }
  const res = await post({ action: 'preview', table });
  if (res.success && res.rows.length) {
    const tbl = document.getElementById('src-preview-table');
    const cols = Object.keys(res.rows[0]);
    tbl.innerHTML = '<thead><tr>' + cols.map(c => `<th>${c}</th>`).join('') + '</tr></thead>'
      + '<tbody>' + res.rows.map(r => '<tr>' + cols.map(c => `<td title="${r[c]}">${r[c] ?? '<em style="color:var(--muted)">NULL</em>'}</td>`).join('') + '</tr>').join('') + '</tbody>';
    document.getElementById('src-preview').classList.remove('hidden');
  }
}

async function loadColumns() {
  const srcTable = document.getElementById('src-table').value;
  const tgtTable = document.getElementById('tgt-table').value;

  const [srcRes, tgtRes] = await Promise.all([
    post({ action: 'get_columns', side: 'source', table: srcTable }),
    post({ action: 'get_columns', side: 'target', table: tgtTable })
  ]);

  sourceCols = srcRes.columns || [];
  targetCols = tgtRes.columns || [];
  buildMappingTable();
  goStep(3);
}

function buildMappingTable() {
  const tbody = document.getElementById('mapping-body');
  tbody.innerHTML = '';

  sourceCols.forEach(col => {
    const isSourcePK = col.key === 'PRI';

    // Auto-match source col to same-named target col (excluding target PK)
    const autoMatch = targetCols.find(t =>
      t.name.toLowerCase() === col.name.toLowerCase() && t.key !== 'PRI'
    );

    // Target dropdown: exclude target PK (it always auto-increments)
    const nonPKTargets = targetCols.filter(t => t.key !== 'PRI');

    const opts = '<option value="">— Skip —</option>' +
      nonPKTargets.map(t =>
        '<option value="' + t.name + '"' + (autoMatch && t.name === autoMatch.name ? ' selected' : '') + '>' + t.name + '</option>'
      ).join('');

    const matchedType = autoMatch
      ? '<span class="col-type">' + autoMatch.type + '</span>'
      : '<span class="col-type" style="color:var(--muted)">—</span>';

    const pkBadge = isSourcePK ? '<span class="col-key">PK</span>' : '';
    const colId = col.name.replace(/[^a-z0-9]/gi, '-');

    tbody.innerHTML += '<tr class="mapping-row">' +
      '<td><strong class="mono">' + col.name + '</strong> ' + pkBadge + '</td>' +
      '<td><span class="col-type">' + col.type + '</span></td>' +
      '<td class="arrow">→</td>' +
      '<td><select class="target-select" data-source="' + col.name + '" data-is-pk="0" onchange="updateTargetType(this)">' + opts + '</select></td>' +
      '<td id="type-' + colId + '">' + matchedType + '</td>' +
      '</tr>';
  });
}

function updateTargetType(sel) {
  const srcName = sel.dataset.source;
  const tgtName = sel.value;
  const cell = document.getElementById('type-' + srcName.replace(/[^a-z0-9]/gi,'-'));
  if (!cell) return;
  if (tgtName) {
    const col = targetCols.find(t => t.name === tgtName);
    cell.innerHTML = col ? `<span class="col-type">${col.type}</span>` : '';
  } else {
    cell.innerHTML = '<span class="col-type" style="color:var(--muted)">—</span>';
  }
}

function buildSummary() {
  const selects   = document.querySelectorAll('.target-select');
  const srcTable  = document.getElementById('src-table').value;
  const tgtTable  = document.getElementById('tgt-table').value;
  const srcDb     = document.getElementById('src-db').value.trim();
  const tgtDb     = document.getElementById('tgt-db').value.trim();

  const mapping = [];
  selects.forEach(s => {
    if (s.value) mapping.push({ source: s.dataset.source, target: s.value });
  });

  document.getElementById('summary-text').textContent =
    mapping.length + ' column(s) mapped from "' + srcTable + '" → "' + tgtTable + '"';

  // Build SQL
  if (!mapping.length) return;

  const tgtCols = mapping.map(m => '`' + m.target + '`').join(',\n  ');
  const srcCols = mapping.map(m => '`' + m.source + '`').join(',\n  ');

  const sql = 'SET FOREIGN_KEY_CHECKS=0;\n\n' +
    'INSERT INTO `' + tgtDb + '`.`' + tgtTable + '`\n(\n  ' + tgtCols + '\n)\n' +
    'SELECT\n  ' + srcCols + '\n' +
    'FROM `' + srcDb + '`.`' + srcTable + '`\nORDER BY id;\n\n' +
    'SET FOREIGN_KEY_CHECKS=1;';

  document.getElementById('sql-output').textContent = sql;
}

function copySQL() {
  const sql = document.getElementById('sql-output').textContent;
  navigator.clipboard.writeText(sql).then(() => {
    const msg = document.getElementById('copy-msg');
    msg.classList.remove('hidden');
    setTimeout(() => msg.classList.add('hidden'), 2000);
  });
}

function addLog(msg, type='info') {
  const log = document.getElementById('migration-log');
  const now = new Date().toLocaleTimeString();
  const div = document.createElement('div');
  div.className = 'log-line';
  div.innerHTML = `<span class="log-time">${now}</span><span class="log-${type}">${msg}</span>`;
  log.appendChild(div);
  log.scrollTop = log.scrollHeight;
}

async function runMigration() {
  const selects = document.querySelectorAll('.target-select');
  const mapping = [];
  selects.forEach(s => {
    if (s.value) mapping.push({ source: s.dataset.source, target: s.value });
  });

  if (!mapping.length) { alert('Please map at least one column.'); return; }

  const btn = document.getElementById('btn-run');
  btn.disabled = true;
  btn.textContent = 'Migrating...';

  document.getElementById('progress-panel').style.display = 'block';
  document.getElementById('migration-log').innerHTML = '';
  document.getElementById('result-card').classList.add('hidden');
  document.getElementById('progress-fill').style.width = '10%';

  addLog(`Starting migration: ${mapping.length} column(s) mapped`, 'info');
  addLog(`Source: ${document.getElementById('src-table').value}`, 'info');
  addLog(`Target: ${document.getElementById('tgt-table').value}`, 'info');

  const truncate = document.getElementById('opt-truncate').checked;
  if (truncate) addLog('Truncating target table...', 'info');

  // Animate progress
  let prog = 10;
  const ticker = setInterval(() => {
    prog = Math.min(prog + 5, 85);
    document.getElementById('progress-fill').style.width = prog + '%';
  }, 400);

  const res = await post({
    action: 'migrate',
    source_table: document.getElementById('src-table').value,
    target_table: document.getElementById('tgt-table').value,
    mapping: JSON.stringify(mapping),
    truncate: truncate ? 'true' : 'false'
  });

  clearInterval(ticker);
  document.getElementById('progress-fill').style.width = '100%';

  btn.disabled = false;
  btn.textContent = '🚀 Run Migration';

  if (res.success) {
    addLog(`✓ ${res.message}`, 'ok');
    if (res.errors && res.errors.length) {
      res.errors.forEach(e => addLog('✗ ' + e, 'err'));
    }

    const allOk = !res.errors || res.errors.length === 0;
    const card  = document.getElementById('result-card');
    card.className = 'result-card ' + (allOk ? 'success' : 'partial');
    card.innerHTML = `
      <div class="result-num" style="color:${allOk ? 'var(--accent)' : 'var(--warn)'}">${res.inserted}</div>
      <div class="result-label">rows successfully inserted out of ${res.total} total</div>
      ${res.errors && res.errors.length ? `<div style="margin-top:12px;font-size:13px;color:var(--warn)">${res.errors.length} batch error(s) — check log above</div>` : ''}
    `;
    card.classList.remove('hidden');
  } else {
    addLog('✗ ' + res.message, 'err');
  }
}
</script>
</body>
</html>