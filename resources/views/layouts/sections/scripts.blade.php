<!-- BEGIN: Vendor JS-->
<script src="https://cdnjs.cloudflare.com/ajax/libs/boxicons/2.1.0/dist/boxicons.min.js" integrity="sha512-y8/3lysXD6CUJkBj4RZM7o9U0t35voPBOSRHLvlUZ2zmU+NLQhezEpe/pMeFxfpRJY7RmlTv67DYhphyiyxBRA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css" integrity="sha512-SzlrxWUlpfuzQ+pcUCosxcglQRNAq/DZjVsC0lE40xsADsfeQoEypE+enwcOiGjk/bSuGGKHEyjSoQ1zVisanQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<script src="{{ asset('assets/vendor/libs/jquery/jquery.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/popper/popper.js') }}"></script>
<script src="{{ asset('assets/vendor/js/bootstrap.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
<script src="{{ asset('assets/vendor/js/menu.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    toastr.options = {
        "closeButton": true,
        "progressBar": true,
        "positionClass": "toast-top-right",
        "timeOut": "3000"
    };
</script>
@yield('vendor-script')

<!-- BEGIN: Theme JS-->
<script src="{{ asset('assets/js/main.js') }}"></script>
<!-- END: Theme JS-->

<!-- CUstom -->
<script src="{{ asset('assets/js/custom.js') }}"></script>

<!-- Pricing Modal JS-->
@stack('pricing-script')
<!-- END: Pricing Modal JS-->

<!-- BEGIN: Page JS-->
@yield('page-script')
@stack('page-script')
<!-- END: Page JS-->

<!-- Dynamic Column Visibility & Sortable (Late-loaded to respect theme constraints) -->
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
    function loadScript(src, onload) {
        const script = document.createElement('script');
        script.src = src;
        if (onload) script.onload = onload;
        document.head.appendChild(script);
    }

    if (typeof jQuery !== 'undefined' && typeof $.fn.dataTable !== 'undefined') {
        // Only load ColReorder if not on orders page or if explicitly needed
        if (!window.location.pathname.includes('/orders') || document.querySelector('[data-enable-colreorder="true"]')) {
            loadScript(
                'https://cdn.datatables.net/colreorder/1.5.4/js/dataTables.colReorder.min.js',
                function () {
                    loadScript('{{ asset("assets/js/column-visibility.js") }}');
                }
            );
        } else {
            // Load column-visibility.js without ColReorder for orders page
            loadScript('{{ asset("assets/js/column-visibility.js") }}');
        }
    }
</script>
<!-- BEGIN: Custom Scripts -->
@stack('scripts')
<!-- END: Custom Scripts -->
