<!-- ======= Sidebar ======= -->
<aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

        <!-- Dashboard Nav -->
        <li class="nav-heading">Dashboard</li>

        <li class="nav-item">
            <a class="nav-link "href="{{ route('Dashboard.dashboard') }}">
                <i class="bi bi-house-door-fill"></i>
                <span>Dashboard</span>
            </a>
        </li><!-- End Dashboard Nav -->

        <!-- Master Nav -->
        <li class="nav-heading">Master</li>

        <li class="nav-item">
        <a class="nav-link" href="{{ route('material.index') }}">
          <i class="bi bi-box"></i><span>Material</span>
        </a>
    
      </li><!-- End Charts Nav -->

      <li class="nav-item">
        <a class="nav-link " href="{{ route('produk.index') }}">
          <i class="bi bi-card-list"></i><span>Produk</span>
        </a>
    
      </li><!-- End Charts Nav -->

      <li class="nav-heading">Transaksi</li>

<li class="nav-item">
<a class="nav-link" href="{{ route('aktivitas.index') }}">
  <i class="bi bi-grid"></i><span>Aktivitas</span>
</a>

</li><!-- End Charts Nav -->




</aside><!-- End Sidebar-->

<a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i
        class="bi bi-arrow-up-short"></i></a>

<script>
    var title = document.title;
    console.log(title);
</script>