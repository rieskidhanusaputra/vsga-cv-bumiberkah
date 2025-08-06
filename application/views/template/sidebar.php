<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-secondary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center mb-4" href="">
        <div class="sidebar-brand-icon my-auto">
            <i class="fas fa-building"></i>
        </div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0 mt-3">

    <!-- Nav Item - Pages Collapse Menu -->
    <!-- Nav Item - Artikel Dropdown -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo"
            aria-expanded="true" aria-controls="collapseTwo">
            <i class="fas fa-newspaper fa-fw me-2"></i>
            <span>Artikel</span>
        </a>
        <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <?php if (!empty($artikel_list)): ?>
                    <?php foreach ($artikel_list as $artikel): ?>
                        <a class="collapse-item" href="<?= base_url('menu/detail/' . $artikel['id']) ?>">
                            <?= substr($artikel['judul'], 0, 17) . (strlen($artikel['judul']) > 17 ? '...' : '') ?>
                        </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>Tidak ada artikel ditemukan.</p>
                <?php endif; ?>
            </div>
        </div>
    </li>

    <!-- Nav Item - Charts -->
    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('menu/event') ?>">
            <i class="fas fa-calendar-alt fa-fw me-2"></i>
            <span>Event</span></a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('menu/galeri') ?>">
            <i class="fas fa-images fa-fw me-2"></i>
            <span>Galeri Foto</span></a>
    </li>

    <!-- Nav Item - Tables -->
    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('menu/klien') ?>">
            <i class="fas fa-handshake fa-fw me-2"></i>
            <span>Klien Kami</span></a>
    </li>

    <?php if ($this->session->userdata('user_id')): ?>
        <li class="nav-item">
            <a class="nav-link" href="<?= base_url('auth/logout') ?>">
                <i class="fas fa-sign-out-alt fa-fw me-2"></i>
                <span>Logout</span>
            </a>
        </li>
    <?php else: ?>
        <li class="nav-item">
            <a class="nav-link" href="<?= base_url('auth/login') ?>">
                <i class="fas fa-sign-in-alt fa-fw me-2"></i>
                <span>Login</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?= base_url('auth/register') ?>">
                <i class="fas fa-user-plus fa-fw me-2"></i>
                <span>Register</span>
            </a>
        </li>
    <?php endif; ?>

    <!-- <hr class="sidebar-divider d-none d-md-block"> -->

</ul>
<!-- End of Sidebar -->