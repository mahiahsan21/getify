<style>
  .sidebar-nav .nav-content a i {
    font-size: .9rem;
}
</style>
<!-- ======= Sidebar ======= -->
<aside id="sidebar" class="sidebar">

<ul class="sidebar-nav" id="sidebar-nav">

  <li class="nav-item">
    <a class="nav-link <?= $page != 'home' ? 'collapsed' : '' ?>" href="./">
      <i class="bi bi-grid"></i>
      <span>Dashboard</span>
    </a>
  </li><!-- End Dashboard Nav -->
  <li class="nav-item">
    <a class="nav-link <?= !in_array($page, ['LostNewPost', 'FoundNewPost', 'Lost_Post_List','Found_Item_List']) ? 'collapsed' : '' ?>" data-bs-target="#post-nav" data-bs-toggle="collapse" href="#" data-bs-collapse="<?= in_array($page, ['LostNewPost', 'FoundNewPost', 'Lost_Post_List']) ? 'true' : 'false' ?>">
      <i class="bi bi-menu-button-wide"></i><span>POST</span><i class="bi bi-chevron-down ms-auto"></i>
    </a>
    <ul id="post-nav" class="nav-content collapse <?= in_array($page, ['LostNewPost', 'FoundNewPost', 'Lost_Post_List','Found_Item_List']) ? 'show' : '' ?> " data-bs-parent="#sidebar-nav">
      <li>
        <a href="?page=LostNewPost" class="<?= $page == 'LostNewPost' ? 'active' : '' ?>">
          <i class="bi bi-circle" style="font-size:.9rem"></i><span>Lost Post</span>
        </a>
      </li>
      <li>
        <a href="?page=Lost_Post_List" class="<?= $page == 'Lost_Post_List' ? 'active' : '' ?>">
          <i class="bi bi-circle" style="font-size:.9rem"></i><span>Lost Post List</span>
        </a>
      </li>
      <li>
        <a href="?page=Found_Item_List" class="<?= $page == 'Found_Item_List' ? 'active' : '' ?>">
          <i class="bi bi-circle"></i><span>Found Items</span>
        </a>
      </li>
    </ul>
  </li>
  <?php //endif; ?>

</ul>

</aside><!-- End Sidebar-->