<?php
// includes/footer.php
$is_logged_in = isset($_SESSION['user_id']);
$current_page = basename($_SERVER['PHP_SELF']);
?>

<?php if ($is_logged_in && $current_page !== 'login.php' && $current_page !== 'signup.php'): ?>
    </div> <!-- End main-content -->
<?php endif; ?>

<script src="../assets/js/script.js"></script>
</body>

</html>