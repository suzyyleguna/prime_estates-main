<?php
// includes/footer.php
// Closes the HTML layout for both admin and public views.
?>

<?php if (is_logged_in() && !isset($plain_layout)): ?>
            </div><!-- /.main-content -->
        </main><!-- /.content-area -->
    </div><!-- /.app-container -->
<?php endif; ?>

<footer class="site-footer">
    <div class="footer-inner">
        <div class="footer-brand">
            <i class="fas fa-layer-group" style="color:var(--primary);transform:rotate(-10deg);"></i>
            <span><span style="color:var(--primary);">Prime</span><span style="color:var(--accent);">Estates</span></span>
        </div>
        <p><?php echo htmlspecialchars(get_setting('footer_text', '© 2026 Prime Estates Management System')); ?></p>
        <p style="font-size:0.8rem;opacity:0.6;margin-top:0.25rem;">Prime Estates — Tanzania's Premier Secure Real Estate Portal</p>
    </div>
</footer>

<!-- App JS -->
<script src="<?php echo url('assets/js/app.js'); ?>"></script>

</body>
</html>