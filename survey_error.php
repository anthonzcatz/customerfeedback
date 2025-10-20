<?php if (!defined('DB_ACCESS')) {
    define('DB_ACCESS', true);
} ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include 'structure/head.php'; ?>
</head>

<body x-data="{ page: 'surveys', 'darkMode': true, 'stickyMenu': false, 'navigationOpen': false }"
    x-init="
         darkMode = JSON.parse(localStorage.getItem('darkMode'));
         $watch('darkMode', value => localStorage.setItem('darkMode', JSON.stringify(value)))"
    :class="{'b eh': darkMode === true}">
    <?php include 'structure/header.php'; ?>

    <main>
        <section class="i pg fh rm ji gp uq">
            <div class="animate_top bb ze rj ki xn vq">
                <h2 class="fk vj pr kk wm on/5 gq/2 bb _b">Survey Not Found</h2>
                <p class="bb on/5 wo/5 hq" style="width: 50%; margin-left: auto; margin-right: auto;">
                    <?php echo isset($message) ? htmlspecialchars($message) : 'The requested survey could not be found or is no longer available.'; ?>
                </p>
            </div>

            <div class="i va bb ye ki xn wq jb mo">
                <div class="animate_top w-full" style="max-width: 600px; margin-left: auto; margin-right: auto; text-align: center;">
                    <div style="padding: 3rem; background: white; border-radius: 0.5rem; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);">
                        <div style="font-size: 4rem; margin-bottom: 1rem;">📋</div>
                        <h3 style="font-size: 1.5rem; font-weight: 600; margin-bottom: 1rem; color: #374151;">
                            Oops! Survey Not Available
                        </h3>
                        <p style="color: #6b7280; margin-bottom: 2rem; line-height: 1.6;">
                            The survey you're looking for might have been moved, deleted, or is temporarily unavailable.
                        </p>
                        
                        <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                            <a href="survey_list.php" 
                               style="display: inline-flex; align-items: center; padding: 0.75rem 1.5rem; background: #3b82f6; color: white; text-decoration: none; border-radius: 0.5rem; font-weight: 500; transition: background 0.2s;">
                                📊 Browse All Surveys
                            </a>
                            <a href="index.php" 
                               style="display: inline-flex; align-items: center; padding: 0.75rem 1.5rem; background: #f3f4f6; color: #374151; text-decoration: none; border-radius: 0.5rem; font-weight: 500; transition: background 0.2s;">
                                🏠 Go Home
                            </a>
                        </div>
                        
                        <div style="margin-top: 2rem; padding-top: 2rem; border-top: 1px solid #e5e7eb;">
                            <p style="font-size: 0.875rem; color: #9ca3af;">
                                Need help? <a href="mailto:support@example.com" style="color: #3b82f6; text-decoration: none;">Contact Support</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php include 'structure/footer.php'; ?>
    <script defer src="bundle.js"></script>
</body>

</html>
