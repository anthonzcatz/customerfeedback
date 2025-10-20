<?php
// Include database configuration and auth helper
require_once 'src/db_config.php';
require_once 'src/auth_helper.php';

// Check if user is already logged in
// if (isAuthenticated()) {
//     header("Location: index.php");
//     exit();
// }
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <?php include 'structure/head.php'; ?>
</head>

<body x-data="{ page: 'signin', 'darkMode': true, 'stickyMenu': false, 'navigationOpen': false, 'scrollTop': false }"
  x-init="
         darkMode = JSON.parse(localStorage.getItem('darkMode'));
         $watch('darkMode', value => localStorage.setItem('darkMode', JSON.stringify(value)))"
  :class="{'b eh': darkMode === true}">
  <!-- ===== Header Start ===== -->
  <?php include 'structure/header.php'; ?>
  <!-- ===== Header End ===== -->

  <main>
    <!-- ===== SignIn Form Start ===== -->
    <section class="i pg fh rm ki xn vq gj qp gr hj rp hr">
      <!-- Bg Shapes -->
      <img src="images/shape-06.svg" alt="Shape" class="h j k" />
      <img src="images/shape-03.svg" alt="Shape" class="h l m" />
      <img src="images/shape-17.svg" alt="Shape" class="h n o" />
      <img src="images/shape-18.svg" alt="Shape" class="h p q" />

      <div class="animate_top bb af i va sg hh sm vk xm yi _n jp hi ao kp">
        <!-- Bg Border -->
        <span class="rc h r s zd/2 od zg gh"></span>
        <span class="rc h r q zd/2 od xg mh"></span>

        <div class="rj">
          <h2 class="ek ck kk wm xb">Sign in to your Account</h2>
          <p>Enter your username and password to access your account</p>

        </div>

        <!-- Alert Messages -->
        <div id="alert-container" class="mb-4"></div>

        <form id="signin-form" class="sb">
          <div class="wb">
            <label class="rc kk wm vb" for="username">Username</label>
            <input type="text" name="username" id="username" placeholder="Enter your username"
              class="vd hh rg zk _g ch hm dm fm pl/50 xi mi sm xm pm dn/40" required />
          </div>

          <div class="wb">
            <label class="rc kk wm vb" for="password">Password</label>
            <input type="password" name="password" id="password" placeholder="Enter your password"
              class="vd hh rg zk _g ch hm dm fm pl/50 xi mi sm xm pm dn/40" required />
          </div>

          <button type="submit" id="signin-btn" class="vd rj ek rc rg gh lk ml il _l gi hi">
            <span id="signin-text">Sign In</span>
            <span id="signin-loading" style="display: none;">Signing in...</span>
          </button>

        </form>
      </div>
    </section>
    <!-- ===== SignIn Form End ===== -->
  </main>
  <!-- ===== Footer Start ===== -->
  <?php include 'structure/footer.php'; ?>

  <!-- ===== Footer End ===== -->

  <!-- ====== Back To Top Start ===== -->
  <button class="xc wf xf ie ld vg sr gh tr g sa ta _a" @click="window.scrollTo({top: 0, behavior: 'smooth'})"
    @scroll.window="scrollTop = (window.pageYOffset > 50) ? true : false" :class="{ 'uc' : scrollTop }">
    <svg class="uh se qd" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
      <path
        d="M233.4 105.4c12.5-12.5 32.8-12.5 45.3 0l192 192c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L256 173.3 86.6 342.6c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3l192-192z" />
    </svg>
  </button>

  <!-- ====== Back To Top End ===== -->

  <style>
    /* Mobile responsive heading */
    @media (max-width: 767px) {
      .ek.ck.kk.wm.xb {
        white-space: nowrap !important;
        font-size: 1.5rem !important;
        line-height: 1.2 !important;
      }
    }

    @media (max-width: 480px) {
      .ek.ck.kk.wm.xb {
        font-size: 1.25rem !important;
      }
    }

    /* SweetAlert button styles - always visible, no hover effects */
    .swal-button-error,
    .swal-button-warning {
      background-color: #EF4444 !important;
      color: white !important;
      border: none !important;
      padding: 10px 24px !important;
      font-size: 16px !important;
      font-weight: 500 !important;
      border-radius: 6px !important;
      cursor: pointer !important;
      opacity: 1 !important;
      visibility: visible !important;
      display: inline-block !important;
    }

    .swal-button-warning {
      background-color: #4F46E5 !important;
    }

    /* Remove all hover effects */
    .swal-button-error:hover,
    .swal-button-warning:hover,
    .swal-button-error:focus,
    .swal-button-warning:focus {
      background-color: #EF4444 !important;
      opacity: 1 !important;
      outline: none !important;
      box-shadow: none !important;
    }

    .swal-button-warning:hover,
    .swal-button-warning:focus {
      background-color: #4F46E5 !important;
    }
  </style>

  <script defer src="bundle.js"></script>

  <!-- SweetAlert2 CDN -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!-- AJAX Authentication Script -->
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const signinForm = document.getElementById('signin-form');
      const signinBtn = document.getElementById('signin-btn');
      const signinText = document.getElementById('signin-text');
      const signinLoading = document.getElementById('signin-loading');

      // Show loading state
      function showLoading() {
        signinBtn.disabled = true;
        signinText.style.display = 'none';
        signinLoading.style.display = 'inline';
      }

      // Hide loading state
      function hideLoading() {
        signinBtn.disabled = false;
        signinText.style.display = 'inline';
        signinLoading.style.display = 'none';
      }

      // Handle form submission
      signinForm.addEventListener('submit', async function(e) {
        e.preventDefault();

        const formData = new FormData(signinForm);
        const username = formData.get('username').trim();
        const password = formData.get('password');

        // Basic validation
        if (!username || !password) {
          Swal.fire({
            icon: 'warning',
            title: 'Validation Error',
            text: 'Please enter both username and password.',
            confirmButtonText: 'OK',
            buttonsStyling: false,
            customClass: {
              confirmButton: 'swal-button-warning'
            }
          });
          return;
        }

        // Only show loading after validation passes
        showLoading();

        try {
          const response = await fetch('api/auth/login.php', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
            },
            body: JSON.stringify({
              username: username,
              password: password
            })
          });

          const data = await response.json();

          if (data.success) {
            Swal.fire({
              icon: 'success',
              title: 'Login Successful!',
              text: data.message,
              confirmButtonColor: '#10B981',
              timer: 2000,
              timerProgressBar: true,
              showConfirmButton: false
            }).then(() => {
              window.location.href = data.redirect;
            });
          } else {
            Swal.fire({
              icon: 'error',
              title: 'Login Failed',
              text: data.message,
              confirmButtonText: 'OK',
              buttonsStyling: false,
              customClass: {
                confirmButton: 'swal-button-error'
              }
            });
          }
        } catch (error) {
          console.error('Login error:', error);
          Swal.fire({
            icon: 'error',
            title: 'Connection Error',
            text: 'An error occurred. Please check your connection and try again.',
            confirmButtonText: 'OK',
            buttonsStyling: false,
            customClass: {
              confirmButton: 'swal-button-error'
            }
          });
        } finally {
          hideLoading();
        }
      });
    });
  </script>
</body>

</html>