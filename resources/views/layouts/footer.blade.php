@push('styles')
<style>
    .custom-footer {
        background-color: #e0f8f5 !important;
        font-size: 1rem; /* lebih besar dari text-sm */
        border-top: 1px solid #c0e6de;
    }
</style>
@endpush

<footer class="main-footer custom-footer p-3">
    <div class="float-right d-none d-sm-inline">
        Versi 1.0
    </div>
    <strong>&copy; {{ date('Y') }} <a href="#">Aplikasi Manajemen PKL</a>.</strong> All rights reserved.
</footer>
