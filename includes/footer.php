    </main>
</div><!-- /main-wrapper -->
</div><!-- /app-container -->

<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<script src="<?php echo APP_URL; ?>/assets/js/app.js"></script>
<?php if (isset($include_charts) && $include_charts): ?>
<script src="<?php echo APP_URL; ?>/assets/js/charts.js"></script>
<?php endif; ?>
<?php if (isset($page_js)): ?>
<script><?php echo $page_js; ?></script>
<?php endif; ?>

<script>
// Load notifications on page load
document.addEventListener('DOMContentLoaded', function() {
    loadNotifications();
    // Auto-refresh notifications every 30 seconds
    setInterval(loadNotifications, 30000);
    // Auto-open active submenu
    var activeItems = document.querySelectorAll('.submenu .nav-item.active');
    activeItems.forEach(function(item) {
        var submenu = item.closest('.submenu');
        if (submenu) submenu.classList.add('open');
    });
});
</script>
</body>
</html>
