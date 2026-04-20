<?php

use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Http;
use Spatie\Permission\Models\Permission;

/*
 * Assign Role to User
 */
if (!function_exists('assignRole')) {
    function assignRole($user, $role) {
        try {
            if ($role != null && $role != '') {
                $role_exists = Role::where('name', $role)->first();
    
                // Check if role exists
                if (!$role_exists) {
                    // If not exists, then create
                    $role_exists = Role::create(['name' => $role]);
                }
    
                if (!$user->hasRole($role)) {
                    $user->assignRole($role);
                }
            }
            return true;
        } catch (\Exception $e) {
            \Log::error($e->getMessage());
            return false;
        }
    }
}

if (!function_exists('sidebarVariation')) {
    function sidebarVariation()
    {

        /// for sidebar
        $variation['sidebar'] = 'bg_img';

        //for selector
        $variation['selector'] = 'capsule--rounded';

        //for overlay
        $variation['overlay'] = 'overlay--indigo';

        //Opacity
        $variation['opacity'] = 'overlay--opacity-8'; // 1-10

        return $variation;
    }
}

if (!function_exists('slug')) {
    function slug($string)
    {
        return Illuminate\Support\Str::slug($string);
    }
}

if (!function_exists('shortDescription')) {
    function shortDescription($string, $length = 120)
    {
        return Illuminate\Support\Str::limit($string, $length);
    }
}

if (!function_exists('shortCodeReplacer')) {
    function shortCodeReplacer($shortCode, $replace_with, $template_string)
    {
        return str_replace($shortCode, $replace_with, $template_string);
    }
}

if (!function_exists('verificationCode')) {
    function verificationCode($length)
    {
        if ($length == 0) return 0;
        $min = pow(10, $length - 1);
        $max = 0;
        while ($length > 0 && $length--) {
            $max = ($max * 10) + 9;
        }
        return random_int($min, $max);
    }
}

if (!function_exists('getNumber')) {
    function getNumber($length = 8)
    {
        $characters = '1234567890';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }
        return $randomString;
    }
}

if (!function_exists('uploadImage')) {
    function uploadImage($file, $location, $size = null, $old = null, $thumb = null)
    {
        $path = makeDirectory($location);
        if (!$path) throw new Exception('File could not been created.');

        if ($old) {
            removeFile($location . '/' . $old);
            removeFile($location . '/thumb_' . $old);
        }
        $filename = uniqid() . time() . '.' . $file->getClientOriginalExtension();
        $image = Image::make($file);
        if ($size) {
            $size = explode('x', strtolower($size));
            $image->resize($size[0], $size[1]);
        }
        $image->save($location . '/' . $filename);

        if ($thumb) {
            $thumb = explode('x', $thumb);
            Image::make($file)->resize($thumb[0], $thumb[1])->save($location . '/thumb_' . $filename);
        }

        return $filename;
    }
}

if (!function_exists('uploadFile')) {
    function uploadFile($file, $location, $size = null, $old = null)
    {
        $path = makeDirectory($location);
        if (!$path) throw new Exception('File could not been created.');

        if ($old) {
            removeFile($location . '/' . $old);
        }

        $filename = uniqid() . time() . '.' . $file->getClientOriginalExtension();
        $file->move($location, $filename);
        return $filename;
    }
}

if (!function_exists('makeDirectory')) {
    function makeDirectory($path)
    {
        if (file_exists($path)) return true;
        return mkdir($path, 0755, true);
    }
}

if (!function_exists('removeFile')) {
    function removeFile($path)
    {
        return file_exists($path) && is_file($path) ? @unlink($path) : false;
    }
}

if (!function_exists('activeTemplate')) {
    function activeTemplate($asset = false)
    {
        $general = GeneralSetting::first(['active_template']);
        $template = $general->active_template;
        $sess = session()->get('template');
        if (trim($sess)) {
            $template = $sess;
        }
        if ($asset) return 'assets/templates/' . $template . '/';
        return 'templates.' . $template . '.';
    }
}

if (!function_exists('activeTemplateName')) {
    function activeTemplateName()
    {
        $general = GeneralSetting::first(['active_template']);
        $template = $general->active_template;
        $sess = session()->get('template');
        if (trim($sess)) {
            $template = $sess;
        }
        return $template;
    }
}

if (!function_exists('loadReCaptcha')) {
    function loadReCaptcha()
    {
        $reCaptcha = Extension::where('act', 'google-recaptcha2')->where('status', 1)->first();
        return $reCaptcha ? $reCaptcha->generateScript() : '';
    }
}

if (!function_exists('loadAnalytics')) {
    function loadAnalytics()
    {
        $analytics = Extension::where('act', 'google-analytics')->where('status', 1)->first();
        return $analytics ? $analytics->generateScript() : '';
    }
}

if (!function_exists('loadTawkto')) {
    function loadTawkto()
    {
        $tawkto = Extension::where('act', 'tawk-chat')->where('status', 1)->first();
        return $tawkto ? $tawkto->generateScript() : '';
    }
}

if (!function_exists('loadFbComment')) {
    function loadFbComment()
    {
        $comment = Extension::where('act', 'fb-comment')->where('status', 1)->first();
        return  $comment ? $comment->generateScript() : '';
    }
}

if (!function_exists('captchaVerify')) {
    function captchaVerify($code, $secret)
    {
        $captcha = Extension::where('act', 'custom-captcha')->where('status', 1)->first();
        $captchaSecret = hash_hmac('sha256', $code, $captcha->shortcode->random_key->value);
        if ($captchaSecret == $secret) {
            return true;
        }
        return false;
    }
}

if (!function_exists('getTrx')) {
    function getTrx($length = 12)
    {
        $characters = 'ABCDEFGHJKMNOPQRSTUVWXYZ123456789';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }
        return $randomString;
    }
}

if (!function_exists('getAmount')) {
    function getAmount($amount, $length = 2)
    {
        $amount = round($amount, $length);
        return $amount + 0;
    }
}

if (!function_exists('showAmount')) {
    function showAmount($amount, $decimal = 2, $separate = true, $exceptZeros = false)
    {
        $separator = '';
        if ($separate) {
            $separator = ',';
        }
        $printAmount = number_format($amount, $decimal, '.', $separator);
        if ($exceptZeros) {
            $exp = explode('.', $printAmount);
            if ($exp[1] * 1 == 0) {
                $printAmount = $exp[0];
            }
        }
        return $printAmount;
    }
}

if (!function_exists('removeElement')) {
    function removeElement($array, $value)
    {
        return array_diff($array, (is_array($value) ? $value : array($value)));
    }
}

if (!function_exists('cryptoQR')) {
    function cryptoQR($wallet)
    {

        return "https://chart.googleapis.com/chart?chs=300x300&cht=qr&chl=$wallet&choe=UTF-8";
    }
}

if (!function_exists('curlContent')) {
    function curlContent($url)
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $result = curl_exec($ch);
        curl_close($ch);
        return $result;
    }
}

if (!function_exists('curlPostContent')) {
    function curlPostContent($url, $arr = null)
    {
        if ($arr) {
            $params = http_build_query($arr);
        } else {
            $params = '';
        }
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $params);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $result = curl_exec($ch);
        curl_close($ch);
        return $result;
    }
}

if (!function_exists('inputTitle')) {
    function inputTitle($text)
    {
        return ucfirst(preg_replace("/[^A-Za-z0-9 ]/", ' ', $text));
    }
}

if (!function_exists('titleToKey')) {
    function titleToKey($text)
    {
        return strtolower(str_replace(' ', '_', $text));
    }
}

if (!function_exists('str_limit')) {
    function str_limit($title = null, $length = 10)
    {
        return \Illuminate\Support\Str::limit($title, $length);
    }
}

if (!function_exists('getIpInfo')) {
    function getIpInfo()
    {
        $ip = $_SERVER["REMOTE_ADDR"];

        //Deep detect ip
        if (filter_var(@$_SERVER['HTTP_X_FORWARDED_FOR'], FILTER_VALIDATE_IP)) {
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
        }
        if (filter_var(@$_SERVER['HTTP_CLIENT_IP'], FILTER_VALIDATE_IP)) {
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        }


        $xml = @simplexml_load_file("http://www.geoplugin.net/xml.gp?ip=" . $ip);


        $country = @$xml->geoplugin_countryName;
        $city = @$xml->geoplugin_city;
        $area = @$xml->geoplugin_areaCode;
        $code = @$xml->geoplugin_countryCode;
        $long = @$xml->geoplugin_longitude;
        $lat = @$xml->geoplugin_latitude;

        $data['country'] = $country;
        $data['city'] = $city;
        $data['area'] = $area;
        $data['code'] = $code;
        $data['long'] = $long;
        $data['lat'] = $lat;
        $data['ip'] = request()->ip();
        $data['time'] = date('d-m-Y h:i:s A');


        return $data;
    }
}

if (!function_exists('osBrowser')) {
    function osBrowser()
    {
        $userAgent = $_SERVER['HTTP_USER_AGENT'];
        $osPlatform = "Unknown OS Platform";
        $osArray = array(
            '/windows nt 10/i' => 'Windows 10',
            '/windows nt 6.3/i' => 'Windows 8.1',
            '/windows nt 6.2/i' => 'Windows 8',
            '/windows nt 6.1/i' => 'Windows 7',
            '/windows nt 6.0/i' => 'Windows Vista',
            '/windows nt 5.2/i' => 'Windows Server 2003/XP x64',
            '/windows nt 5.1/i' => 'Windows XP',
            '/windows xp/i' => 'Windows XP',
            '/windows nt 5.0/i' => 'Windows 2000',
            '/windows me/i' => 'Windows ME',
            '/win98/i' => 'Windows 98',
            '/win95/i' => 'Windows 95',
            '/win16/i' => 'Windows 3.11',
            '/macintosh|mac os x/i' => 'Mac OS X',
            '/mac_powerpc/i' => 'Mac OS 9',
            '/linux/i' => 'Linux',
            '/ubuntu/i' => 'Ubuntu',
            '/iphone/i' => 'iPhone',
            '/ipod/i' => 'iPod',
            '/ipad/i' => 'iPad',
            '/android/i' => 'Android',
            '/blackberry/i' => 'BlackBerry',
            '/webos/i' => 'Mobile'
        );
        foreach ($osArray as $regex => $value) {
            if (preg_match($regex, $userAgent)) {
                $osPlatform = $value;
            }
        }
        $browser = "Unknown Browser";
        $browserArray = array(
            '/msie/i' => 'Internet Explorer',
            '/firefox/i' => 'Firefox',
            '/safari/i' => 'Safari',
            '/chrome/i' => 'Chrome',
            '/edge/i' => 'Edge',
            '/opera/i' => 'Opera',
            '/netscape/i' => 'Netscape',
            '/maxthon/i' => 'Maxthon',
            '/konqueror/i' => 'Konqueror',
            '/mobile/i' => 'Handheld Browser'
        );
        foreach ($browserArray as $regex => $value) {
            if (preg_match($regex, $userAgent)) {
                $browser = $value;
            }
        }

        $data['os_platform'] = $osPlatform;
        $data['browser'] = $browser;

        return $data;
    }
}

if (!function_exists('siteName')) {
    function siteName()
    {
        $general = GeneralSetting::first();
        $sitname = str_word_count($general->sitename);
        $sitnameArr = explode(' ', $general->sitename);
        if ($sitname > 1) {
            $title = "<span>$sitnameArr[0] </span> " . str_replace($sitnameArr[0], '', $general->sitename);
        } else {
            $title = "<span>$general->sitename</span>";
        }

        return $title;
    }
}

if (!function_exists('getPageSections')) {
    function getPageSections($arr = false)
    {

        $jsonUrl = resource_path('views/') . str_replace('.', '/', activeTemplate()) . 'sections.json';
        $sections = json_decode(file_get_contents($jsonUrl));
        if ($arr) {
            $sections = json_decode(file_get_contents($jsonUrl), true);
            ksort($sections);
        }
        return $sections;
    }
}

if (!function_exists('getImage')) {
    function getImage($image, $size = null)
    {
        $clean = '';
        if (file_exists($image) && is_file($image)) {
            return asset($image) . $clean;
        }
        if ($size) {
            return route('placeholder.image', $size);
        }
        return asset('assets/images/default.png');
    }
}

if (!function_exists('notify')) {
    function notify($user, $type, $shortCodes = null)
    {

        sendEmail($user, $type, $shortCodes);
        sendSms($user, $type, $shortCodes);
    }
}

if (!function_exists('sendSms')) {
    function sendSms($user, $type, $shortCodes = [])
    {
        $general = GeneralSetting::first();
        $smsTemplate = SmsTemplate::where('act', $type)->where('sms_status', 1)->first();
        $gateway = $general->sms_config->name;
        $sendSms = new SendSms;
        if ($general->sn == 1 && $smsTemplate) {
            $template = $smsTemplate->sms_body;
            foreach ($shortCodes as $code => $value) {
                $template = shortCodeReplacer('{{' . $code . '}}', $value, $template);
            }
            $message = shortCodeReplacer("{{message}}", $template, $general->sms_api);
            $message = shortCodeReplacer("{{name}}", $user->username, $message);
            $sendSms->$gateway($user->mobile, $general->sitename, $message, $general->sms_config);
        }
    }
}

if (!function_exists('sendEmail')) {
    function sendEmail($user, $type = null, $shortCodes = [])
    {
        $general = GeneralSetting::first();
        $emailTemplate = EmailTemplate::where('act', $type)->where('email_status', 1)->first();
        if ($general->en != 1 || !$emailTemplate) {
            return;
        }
        $message = shortCodeReplacer("{{fullname}}", $user->fullname, $general->email_template);
        $message = shortCodeReplacer("{{username}}", $user->username, $message);
        $message = shortCodeReplacer("{{message}}", $emailTemplate->email_body, $message);

        if (empty($message)) {
            $message = $emailTemplate->email_body;
        }

        foreach ($shortCodes as $code => $value) {
            $message = shortCodeReplacer('{{' . $code . '}}', $value, $message);
        }

        $config = $general->mail_config;

        $emailLog = new EmailLog();
        $emailLog->user_id = $user->id;
        $emailLog->mail_sender = $config->name;
        $emailLog->email_from = $general->sitename . ' ' . $general->email_from;
        $emailLog->email_to = $user->email;
        $emailLog->subject = $emailTemplate->subj;
        $emailLog->message = $message;
        $emailLog->save();


        if ($config->name == 'php') {
            sendPhpMail($user->email, $user->username, $emailTemplate->subj, $message, $general);
        } else if ($config->name == 'smtp') {
            sendSmtpMail($config, $user->email, $user->username, $emailTemplate->subj, $message, $general);
        } else if ($config->name == 'sendgrid') {
            sendSendGridMail($config, $user->email, $user->username, $emailTemplate->subj, $message, $general);
        } else if ($config->name == 'mailjet') {
            sendMailjetMail($config, $user->email, $user->username, $emailTemplate->subj, $message, $general);
        }
    }
}

if (!function_exists('sendPhpMail')) {
    function sendPhpMail($receiver_email, $receiver_name, $subject, $message, $general)
    {
        $headers = "From: $general->sitename <$general->email_from> \r\n";
        $headers .= "Reply-To: $general->sitename <$general->email_from> \r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/html; charset=utf-8\r\n";
        @mail($receiver_email, $subject, $message, $headers);
    }
}

if (!function_exists('sendSmtpMail')) {
    function sendSmtpMail($config, $receiver_email, $receiver_name, $subject, $message, $general)
    {
        $mail = new PHPMailer(true);

        try {
            //Server settings
            $mail->isSMTP();
            $mail->Host       = $config->host;
            $mail->SMTPAuth   = true;
            $mail->Username   = $config->username;
            $mail->Password   = $config->password;
            if ($config->enc == 'ssl') {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            } else {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            }
            $mail->Port       = $config->port;
            $mail->CharSet = 'UTF-8';
            //Recipients
            $mail->setFrom($general->email_from, $general->sitename);
            $mail->addAddress($receiver_email, $receiver_name);
            $mail->addReplyTo($general->email_from, $general->sitename);
            // Content
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = $message;
            $mail->send();
        } catch (Exception $e) {
            throw new Exception($e);
        }
    }
}

if (!function_exists('sendSendGridMail')) {
    function sendSendGridMail($config, $receiver_email, $receiver_name, $subject, $message, $general)
    {
        $sendgridMail = new \SendGrid\Mail\Mail();
        $sendgridMail->setFrom($general->email_from, $general->sitename);
        $sendgridMail->setSubject($subject);
        $sendgridMail->addTo($receiver_email, $receiver_name);
        $sendgridMail->addContent("text/html", $message);
        $sendgrid = new \SendGrid($config->appkey);
        try {
            $response = $sendgrid->send($sendgridMail);
        } catch (Exception $e) {
            throw new Exception($e);
        }
    }
}

if (!function_exists('sendMailjetMail')) {
    function sendMailjetMail($config, $receiver_email, $receiver_name, $subject, $message, $general)
    {
        $mj = new \Mailjet\Client($config->public_key, $config->secret_key, true, ['version' => 'v3.1']);
        $body = [
            'Messages' => [
                [
                    'From' => [
                        'Email' => $general->email_from,
                        'Name' => $general->sitename,
                    ],
                    'To' => [
                        [
                            'Email' => $receiver_email,
                            'Name' => $receiver_name,
                        ]
                    ],
                    'Subject' => $subject,
                    'TextPart' => "",
                    'HTMLPart' => $message,
                ]
            ]
        ];
        $response = $mj->post(\Mailjet\Resources::$Email, ['body' => $body]);
    }
}

if (!function_exists('getPaginate')) {
    function getPaginate($paginate = 20)
    {
        return $paginate;
    }
}

if (!function_exists('paginateLinks')) {
    function paginateLinks($data, $design = 'admin.partials.paginate')
    {
        return $data->appends(request()->all())->links($design);
    }
}

if (!function_exists('menuActive')) {
    function menuActive($routeName, $type = null)
    {
        if ($type == 3) {
            $class = 'side-menu--open';
        } elseif ($type == 2) {
            $class = 'sidebar-submenu__open';
        } else {
            $class = 'active';
        }
        if (is_array($routeName)) {
            foreach ($routeName as $key => $value) {
                if (request()->routeIs($value)) {
                    return $class;
                }
            }
        } elseif (request()->routeIs($routeName)) {
            return $class;
        }
    }
}

if (!function_exists('imagePath')) {
    function imagePath()
    {
        $data['gateway'] = [
            'path' => 'assets/images/gateway',
            'size' => '800x800',
        ];
        $data['verify'] = [
            'withdraw' => [
                'path' => 'assets/images/verify/withdraw'
            ],
            'deposit' => [
                'path' => 'assets/images/verify/deposit'
            ]
        ];
        $data['image'] = [
            'default' => 'assets/images/default.png',
        ];
        $data['withdraw'] = [
            'method' => [
                'path' => 'assets/images/withdraw/method',
                'size' => '800x800',
            ]
        ];
        $data['ticket'] = [
            'path' => 'assets/support',
        ];
        $data['language'] = [
            'path' => 'assets/images/lang',
            'size' => '64x64'
        ];
        $data['logoIcon'] = [
            'path' => 'assets/images/logoIcon',
        ];
        $data['favicon'] = [
            'size' => '128x128',
        ];
        $data['extensions'] = [
            'path' => 'assets/images/extensions',
            'size' => '36x36',
        ];
        $data['seo'] = [
            'path' => 'assets/images/seo',
            'size' => '600x315'
        ];
        $data['profile'] = [
            'user' => [
                'path' => 'assets/images/user/profile',
                'size' => '350x300'
            ],
            'admin' => [
                'path' => 'assets/admin/images/profile',
                'size' => '400x400'
            ]
        ];
        return $data;
    }
}

if (!function_exists('diffForHumans')) {
    function diffForHumans($date)
    {
        $lang = session()->get('lang');
        Carbon::setlocale($lang);
        return Carbon::parse($date)->diffForHumans();
    }
}

if (!function_exists('showDateTime')) {
    function showDateTime($date, $format = 'Y-m-d h:i A')
    {
        $lang = session()->get('lang');
        Carbon::setlocale($lang);
        return Carbon::parse($date)->translatedFormat($format);
    }
}

if (!function_exists('sendGeneralEmail')) {
    function sendGeneralEmail($email, $subject, $message, $receiver_name = '')
    {

        $general = GeneralSetting::first();


        if ($general->en != 1 || !$general->email_from) {
            return;
        }


        $message = shortCodeReplacer("{{message}}", $message, $general->email_template);
        $message = shortCodeReplacer("{{fullname}}", $receiver_name, $message);
        $message = shortCodeReplacer("{{username}}", $email, $message);

        $config = $general->mail_config;

        if ($config->name == 'php') {
            sendPhpMail($email, $receiver_name, $subject, $message, $general);
        } else if ($config->name == 'smtp') {
            sendSmtpMail($config, $email, $receiver_name, $subject, $message, $general);
        } else if ($config->name == 'sendgrid') {
            sendSendGridMail($config, $email, $receiver_name, $subject, $message, $general);
        } else if ($config->name == 'mailjet') {
            sendMailjetMail($config, $email, $receiver_name, $subject, $message, $general);
        }
    }
}

if (!function_exists('getContent')) {
    function getContent($data_keys, $singleQuery = false, $limit = null, $orderById = false)
    {
        if ($singleQuery) {
            $content = Frontend::where('data_keys', $data_keys)->orderBy('id', 'desc')->first();
        } else {
            $article = Frontend::query();
            $article->when($limit != null, function ($q) use ($limit) {
                return $q->limit($limit);
            });
            if ($orderById) {
                $content = $article->where('data_keys', $data_keys)->orderBy('id')->get();
            } else {
                $content = $article->where('data_keys', $data_keys)->orderBy('id', 'desc')->get();
            }
        }
        return $content;
    }
}

if (!function_exists('gatewayRedirectUrl')) {
    function gatewayRedirectUrl($type = false)
    {
        if ($type) {
            return 'user.deposit.history';
        } else {
            return 'user.deposit';
        }
    }
}

if (!function_exists('verifyG2fa')) {
    function verifyG2fa($user, $code, $secret = null)
    {
        $ga = new GoogleAuthenticator();
        if (!$secret) {
            $secret = $user->tsc;
        }
        $oneCode = $ga->getCode($secret);
        $userCode = $code;
        if ($oneCode == $userCode) {
            $user->tv = 1;
            $user->save();
            return true;
        } else {
            return false;
        }
    }
}

if (!function_exists('urlPath')) {
    function urlPath($routeName, $routeParam = null)
    {
        if ($routeParam == null) {
            $url = route($routeName);
        } else {
            $url = route($routeName, $routeParam);
        }
        $basePath = route('home');
        $path = str_replace($basePath, '', $url);
        return $path;
    }
}

if (!function_exists('courierPaymentTypes')) {
    function courierPaymentTypes()
    {
        $array = [
            (object) [ 'cod' => __('Cash on Delivery') ],
            (object) [ 'prepaid' => __('Prepaid') ]
        ];

        return collect($array)->unique()->values();
    }
}

if (!function_exists('isDarkThemeEnabled')) {
    function isDarkThemeEnabled()
    {
        if (env('DARK_THEME', false) == true) {
            return true;
        }
        return false;
    }
}

if (!function_exists('getCityState')) {
    function getCityState($pincode)
    {
        if (empty($pincode)) return ['city' => '', 'state' => ''];

        return cache()->remember('pincode_' . $pincode, 86400, function () use ($pincode) {
            try {
                $response = Http::withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (compatible; GlobalNetworkBot/1.0)'
                ])
                ->withOptions([
                    'verify' => false,
                    'curl' => [
                        CURLOPT_SSL_VERIFYPEER => false,
                        CURLOPT_SSL_VERIFYHOST => false,
                    ]
                ])
                ->timeout(10)
                ->get('https://api.postalpincode.in/pincode/' . $pincode);

                $res = $response->json();
                if (is_array($res)) {
                    foreach ($res as $value) {
                        $value = json_decode(json_encode($value));
                        if (isset($value->Status) && $value->Status == "Success" && !empty($value->PostOffice)) {
                            $postoffice = collect($value->PostOffice)->where('DeliveryStatus', 'Delivery')->flatten()->first();
                            if (!$postoffice) {
                                $postoffice = $value->PostOffice[0];
                            }
                            
                            if ($postoffice) {
                                return [
                                    'city'  => $postoffice->Division ?? $postoffice->District ?? '',
                                    'state' => $postoffice->State ?? ''
                                ];
                            }
                        }
                    }
                }

                return ['city' => '', 'state' => ''];

            } catch (\Exception $e) {
                \Log::error("Pincode API Error ($pincode): " . $e->getMessage());
                return ['city' => '', 'state' => ''];
            }
        });
    }
            // dd([
            //     'error_message' => $e->getMessage(),
            //     'error_line'    => $e->getLine(),
            //     'error_file'    => $e->getFile(),
            // ]);
            return ['city' => '', 'state' => ''];
        }
        
if (!function_exists('gramToKg')) {
    function gramToKg($value, $decimal = 2) {
        return round((float)$value / 1000, $decimal);
    }
}

if (!function_exists('sendMessage')) {
    function sendMessage($phone, $ticket, $order_data = [])
    {
        try {

            // Ensure phone number has +91 prefix
            if (!str_starts_with($phone, '+91')) {
                $phone = '+91' . ltrim($phone, '0');
            }
            $url = config('services.instant_api.url');
            $token = config('services.instant_api.token');

            // Fallback if .env or config missing
            if (empty($url) || empty($token)) {
                \Log::warning('sendMessage: Missing config — using fallback values');
                $url = "https://instantbroadcast.in/api/v1/send_templet";
                $token = "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJ1aWQiOiJFVWZDTWh1NTV5RW5yallxNTdQdmFFb1RyWlpqS0dFaSIsInJvbGUiOiJ1c2VyIiwiaWF0IjoxNzUxNjk4MjA2fQ.Qc84Lzcl8d3JdACT_i3lVeBJ0JBVMxewPjGd3yi6zEI";
            }

            $payload = [
                'sendTo' => $phone,
                'templetName' => $ticket,
                'exampleArr' => $order_data,
                'token' => $token,
            ];

            // Safe API call with timeout + error handling
            $response = Http::timeout(10) // wait max 10 seconds
                ->withHeaders(['Accept' => 'application/json'])
                ->withoutVerifying()
                ->post($url, $payload);

            if ($response->successful()) {
                \Log::info('sendMessage: success', [
                    'payload' => $payload,
                    'response' => $response->json()
                ]);
                return true; // ✅ Don’t return JSON here, just success boolean
            } else {
                \Log::error('sendMessage: API responded with error', [
                    'status' => $response->status(),
                    'response' => $response->json(),
                ]);
                return false;
            }
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            // Handles timeout, DNS, SSL, etc.
            \Log::error('sendMessage: Connection failed', [
                'error' => $e->getMessage(),
                'url' => $url,
                'phone' => $phone,
            ]);
            return false;
        } catch (\Throwable $e) {
            // Any other unexpected error
            \Log::error('sendMessage: Unexpected error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return false;
        }
    }

    function sendMessageOld($phone, $ticket, $order_data = [])
    {
        $url = config('services.instant_api.url');
        $token = config('services.instant_api.token');

        if (empty($url) || empty($token)) {
            \Log::error('sendMessage: Missing instant_api config', compact('url', 'token'));
            // return response()->json(['error' => 'API config missing'], 500);
            $url = "https://instantbroadcast.in/api/v1/send_templet";
            $token = "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJ1aWQiOiJFVWZDTWh1NTV5RW5yallxNTdQdmFFb1RyWlpqS0dFaSIsInJvbGUiOiJ1c2VyIiwiaWF0IjoxNzUxNjk4MjA2fQ.Qc84Lzcl8d3JdACT_i3lVeBJ0JBVMxewPjGd3yi6zEI";
        }
        $payload = [
            'sendTo' => $phone,
            'templetName' => $ticket,
            'exampleArr' => $order_data,
            'token' => $token,
        ];

        // $url = env('INSTANT_API_URL');

        $response = Http::withHeaders([
            'Accept' => 'application/json',
        ])->withoutVerifying()->post($url, $payload);

        if ($response->successful()) {
            \Log::info('sendMessage payload and response', [
                'payload' => $payload,
                'response' => $response->json()
            ]);
            return response()->json(['status' => 'Message sent', 'response' => $response->json()]);
        }

        return response()->json([
            'error' => 'Failed to send message',
            'details' => $response->json()
        ], $response->status());
    }
}