<?php
// Example of how to protect a page with authentication
require_once 'src/db_config.php';
require_once 'src/auth_helper.php';

// Require authentication - redirect to signin if not logged in
requireAuth();

// Get current user data
$current_user = getCurrentUser($conn);

// If you need the user ID
$user_id = getCurrentUserId();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <?php include 'structure/head.php'; ?>
</head>

<body x-data="{ page: 'protected', 'darkMode': true, 'stickyMenu': false, 'navigationOpen': false, 'scrollTop': false }"
  x-init="
         darkMode = JSON.parse(localStorage.getItem('darkMode'));
         $watch('darkMode', value => localStorage.setItem('darkMode', JSON.stringify(value)))"
  :class="{'b eh': darkMode === true}">
  <!-- ===== Header Start ===== -->
  <?php include 'structure/header.php'; ?>
  <!-- ===== Header End ===== -->

  <main>
    <section class="i pg fh rm ki xn vq gj qp gr hj rp hr">
      <div class="animate_top bb af i va sg hh sm vk xm yi _n jp hi ao kp">
        <div class="rj">
          <h2 class="ek ck kk wm xb">Protected Page</h2>
          <p>This page requires authentication to access.</p>
          
          <?php if ($current_user): ?>
            <div class="mb-4 p-4 bg-blue-100 border border-blue-400 text-blue-700 rounded">
              <h3>Welcome, <?php echo htmlspecialchars($current_user['user_name']); ?>!</h3>
              <p>Email: <?php echo htmlspecialchars($current_user['email']); ?></p>
              <p>User ID: <?php echo htmlspecialchars($current_user['user_id']); ?></p>
            </div>
          <?php endif; ?>
          
          <div class="mt-4">
            <a href="logout.php" class="vd rj ek rc rg gh lk ml il _l gi hi">
              Logout
            </a>
          </div>
        </div>
      </div>
    </section>
  </main>
  
  <!-- ===== Footer Start ===== -->
  <?php include 'structure/footer.php'; ?>
  <!-- ===== Footer End ===== -->
  
  <script defer src="bundle.js"></script>
</body>

</html>
