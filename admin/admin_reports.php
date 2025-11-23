<?php
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/navbar.php';
?>

<main class="page">
    <div class="container">
        <h1>Admin - Progress Reports</h1>
        <p>High-level overview of how users are using the platform (static examples).</p>

        <section style="margin-top:1.5rem;" class="stats-container">
            <div class="stat-card">
                <div>
                    <h3>Total Users (example)</h3>
                    <p>120 registered users</p>
                </div>
            </div>
            <div class="stat-card">
                <div>
                    <h3>Active This Week</h3>
                    <p>45 users completed at least one workout.</p>
                </div>
            </div>
            <div class="stat-card">
                <div>
                    <h3>Popular Program</h3>
                    <p>Beginner Full Body is the most started plan.</p>
                </div>
            </div>
        </section>

        <section style="margin-top:2rem;">
            <h2>Next Steps</h2>
            <p>You can extend this page to show real metrics from your database, such as:</p>
            <ul style="margin-top:0.5rem; margin-left:1.25rem; list-style:disc;">
                <li>Number of workouts completed per user.</li>
                <li>Most viewed exercise articles.</li>
                <li>Retention by week or month.</li>
            </ul>
        </section>

        <p><a href="admin_dashboard.php" class="btn btn-primary" style="margin-top:2rem;">Back to Admin Dashboard</a></p>
    </div>
</main>

<?php
require __DIR__ . '/../includes/footer.php';
