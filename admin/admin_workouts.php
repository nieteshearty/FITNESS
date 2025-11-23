<?php
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/navbar.php';
?>

<main class="page">
    <div class="container">
        <h1>Admin - Workout Programs</h1>
        <p>Overview of workout programs (static data for now).</p>

        <section style="margin-top:1.5rem;">
            <h2>Existing Programs</h2>
            <div class="classes-grid" style="margin-top:1rem;">
                <div class="class-card">
                    <h2>Beginner Full Body</h2>
                    <p>3 days/week · bodyweight only.</p>
                    <span class="class-tag">Beginner</span>
                </div>
                <div class="class-card">
                    <h2>Home Strength Builder</h2>
                    <p>4 days/week · strength + core focus.</p>
                    <span class="class-tag">Intermediate</span>
                </div>
                <div class="class-card">
                    <h2>HIIT Burn</h2>
                    <p>Short, intense cardio sessions.</p>
                    <span class="class-tag">Advanced</span>
                </div>
            </div>
        </section>

        <section style="margin-top:2rem;">
            <h2>Add New Program (stub)</h2>
            <form class="contact-form" action="#" method="post">
                <div class="form-row">
                    <label for="program_name">Program Name</label>
                    <input type="text" id="program_name" name="program_name" placeholder="e.g. Morning Mobility" />
                </div>
                <div class="form-row">
                    <label for="program_level">Level</label>
                    <input type="text" id="program_level" name="program_level" placeholder="Beginner / Intermediate / Advanced" />
                </div>
                <div class="form-row">
                    <label for="program_desc">Short Description</label>
                    <textarea id="program_desc" name="program_desc" rows="3" placeholder="Describe the focus of this program..."></textarea>
                </div>
                <button type="button" class="btn btn-primary">Save (coming soon)</button>
            </form>
        </section>

        <p><a href="admin_dashboard.php" class="btn btn-primary" style="margin-top:2rem;">Back to Admin Dashboard</a></p>
    </div>
</main>

<?php
require __DIR__ . '/../includes/footer.php';
