<html data-theme="<?= $_SESSION['theme'] ?? 'light' ?>">
<!-- includes\header.php -->
<?php
if (session_status() === PHP_SESSION_NONE) {
	session_start();
}

$role = $_SESSION['user']['role'] ?? '';
$currentPage = basename($_SERVER['PHP_SELF']);
$theme = $_SESSION['theme'] ?? 'light';
?>
<!doctype html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>POS System</title>

	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
	<link rel="stylesheet" href="../assets/css/style.css">
</head>


<body class="bg-light">
	<?php if (isset($_SESSION['user'])): ?>


		<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
			<div class="container-fluid">

				<a class="navbar-brand fw-semibold" href="#">
					POS System
				</a>

				<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
					<span class="navbar-toggler-icon"></span>
				</button>

				<div class="collapse navbar-collapse" id="mainNavbar">
					<ul class="navbar-nav ms-auto align-items-center gap-1">

						<?php if ($role === 'admin'): ?>
							<!-- ADMIN NAV -->
							<li class="nav-item">
								<a class="nav-link <?= $currentPage == 'dashboard.php' ? 'active' : '' ?>" href="dashboard.php">Dashboard</a>
							</li>
							<li class="nav-item">
								<a class="nav-link <?= $currentPage == 'users.php' ? 'active' : '' ?>" href="users.php">Users</a>
							</li>
							<li class="nav-item">
								<a class="nav-link <?= $currentPage == 'products.php' ? 'active' : '' ?>" href="products.php">Products</a>
							</li>
							<li class="nav-item">
								<a class="nav-link <?= $currentPage == 'categories.php' ? 'active' : '' ?>" href="categories.php">Categories</a>
							</li>
							<li class="nav-item">
								<a class="nav-link <?= $currentPage == 'reports_daily.php' ? 'active' : '' ?>" href="reports_daily.php">Reports</a>
							</li>
							<li class="nav-item">
								<a class="nav-link <?= $currentPage == 'business_setting.php' ? 'active' : '' ?>" href="business_setting.php">Settings</a>
							</li>

						<?php elseif ($role === 'cashier'): ?>
							<!-- CASHIER NAV -->
							<li class="nav-item">
								<a class="nav-link <?= $currentPage == 'dashboard.php' ? 'active' : '' ?>" href="dashboard.php">Dashboard</a>
							</li>
							<li class="nav-item">
								<a class="nav-link <?= $currentPage == 'pos.php' ? 'active' : '' ?>" href="pos.php">Start</a>
							</li>
							<li class="nav-item">
								<a class="nav-link <?= $currentPage == 'transactions.php' ? 'active' : '' ?>" href="transactions.php">Transactions</a>
							</li>
						<?php endif; ?>

						<!-- LOGOUT -->
						<li class="nav-item ms-3">
							<a class="btn btn-danger btn-sm px-3" href="../auth/logout.php">
								Logout
							</a>
						</li>

					</ul>
				</div>
			</div>
		</nav>
		<!-- NAVBAR HERE -->
	<?php endif; ?>

	<br>
	<br>



	<?php
	$theme = $_SESSION['theme'] ?? 'light';
	?>
	<html data-theme="<?= $theme ?>">
	<link rel="stylesheet" href="../assets/css/theme.css">
	<script defer src="../assets/js/theme.js"></script>