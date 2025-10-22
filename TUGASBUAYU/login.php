<?php
// login.php
if (isset($_SESSION['user_id'])) {
    header("Location: index.php?page=beranda"); // Diubah dari 'dashboard'
    exit();
}
?>
<div class="row justify-content-center">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header text-center">
                <h4>Login</h4>
            </div>
            <div class="card-body">
                <?php if (isset($_SESSION['error'])) { echo '<div class="alert alert-danger">' . $_SESSION['error'] . '</div>'; unset($_SESSION['error']); } ?>
                <form action="index.php?page=login_proses" method="POST"> <!-- Diubah dari 'login_action' -->
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" name="password" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Login</button>
                </form>
                <!-- Link pendaftaran dihapus -->
            </div>
        </div>
    </div>
</div>