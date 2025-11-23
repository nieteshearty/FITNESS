<?php
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/navbar.php';
?>

<main class="page">
    <div class="container">
        <h1>Admin - Nutrition Plans</h1>
        <p>Example nutrition plans and a stub for adding new ones.</p>

        <section style="margin-top:1.5rem;" class="classes-grid">
            <div class="class-card">
                <h2>Balanced Starter</h2>
                <p>Simple 3-meal plan focusing on whole foods.</p>
                <span class="class-tag">Beginner</span>
            </div>
            <div class="class-card">
                <h2>High Protein Cut</h2>
                <p>Higher protein intake with controlled calories.</p>
                <span class="class-tag">Intermediate</span>
            </div>
            <div class="class-card">
                <h2>Performance Fuel</h2>
                <p>Carb-timed plan for intense training days.</p>
                <span class="class-tag">Advanced</span>
            </div>
        </section>

        <section style="margin-top:2rem;">
            <h2>Add New Plan (stub)</h2>
            <form class="contact-form" action="#" method="post">
                <div class="form-row">
                    <label for="plan_name">Plan Name</label>
                    <input type="text" id="plan_name" name="plan_name" placeholder="e.g. Vegan Basics" />
                </div>
                <div class="form-row">
                    <label for="plan_level">Level</label>
                    <input type="text" id="plan_level" name="plan_level" placeholder="Beginner / Intermediate / Advanced" />
                </div>
                <div class="form-row">
                    <label for="plan_desc">Short Description</label>
                    <textarea id="plan_desc" name="plan_desc" rows="3" placeholder="Describe the focus of this plan..."></textarea>
                </div>
                <button type="button" class="btn btn-primary">Save (coming soon)</button>
            </form>
        </section>

        <p><a href="admin_dashboard.php" class="btn btn-primary" style="margin-top:2rem;">Back to Admin Dashboard</a></p>
    </div>
</main>

<?php
require __DIR__ . '/../includes/footer.php';
