@include("layouts.header")
<div id="wrapper">
@include("layouts.sidebar")
<div id="content-wrapper" class="d-flex flex-column">
@include("layouts.topbar")

@yield("page")
</div>
<!-- Footer -->
<footer class="sticky-footer bg-white">
<div class="container my-auto">
<div class="copyright text-center my-auto">
    <span>2025 &copy; Rent A Car Management System by <a href="http://kamruzzaman.intelsofts.com/" target='_blank'>KAMRUZZAMAN</a></span>
</div>
</div>
</footer>
<!-- End of Footer -->
</div>

@include("layouts.footer")
