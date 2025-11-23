<?php
// education.php converted from education.html
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Fitness Education</title>
  <style>
    * {
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      background-image: url("assets/img/image.png");
      color: #e5dc7e;
      background-repeat: no-repeat;
      background-size: cover;
      background-position: center;
      min-height: 100vh;
    }

    header {
      position: sticky;
      top: 0;
      background: rgba(0, 0, 0, 0.6);
      backdrop-filter: blur(8px);
      z-index: 1000;
    }

    nav ul {
      display: flex;
      list-style: none;
      justify-content: center;
      align-items: center;
      padding: 15px 30px;
      position: relative;
    }

    nav ul li {
      margin: 0 15px;
    }

    nav ul li a {
      text-decoration: none;
      font-size: 16px;
      font-weight: 600;
      color: #e0cb74;
      transition: 0.3s;
      display: flex;
      align-items: center;
      gap: 5px;
    }

    nav ul li a:hover {
      color: #0f0f0c;
    }

    .back-btn {
      background: rgba(213, 191, 80, 0.2);
      padding: 8px 15px;
      border-radius: 20px;
      transition: all 0.3s ease;
      position: absolute;
      right: 30px;
    }

    .back-btn:hover {
      background: #d5bf50;
      transform: translateX(-3px);
    }

    /* Page container */
    .education-container {
      padding: 60px 20px;
      background: rgba(0, 0, 0, 0.7);
      min-height: 100vh;
    }

    h1 {
      text-align: center;
      margin-bottom: 20px;
      font-size: 2.5rem;
    }

    .search-bar {
      display: flex;
      justify-content: center;
      margin-bottom: 25px;
    }

    .search-bar input {
      width: 60%;
      padding: 12px;
      border-radius: 30px;
      border: none;
      outline: none;
      font-size: 16px;
    }

    .categories {
      display: flex;
      justify-content: center;
      gap: 15px;
      flex-wrap: wrap;
      margin-bottom: 30px;
    }

    .category-btn {
      padding: 10px 20px;
      border: none;
      border-radius: 25px;
      background: #171615;
      color: #e0cb74;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
    }

    .category-btn:hover,
    .category-btn.active {
      background: #d5bf50;
      color: #171615;
      transform: scale(1.05);
    }

    .exercise-list {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 25px;
      justify-items: stretch;
      margin-top: 20px;
    }

    .exercise-card {
      background: #65645b;
      padding: 25px;
      border-radius: 15px;
      text-align: center;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
      transition: 0.3s;
    }

    .exercise-card:hover {
      transform: translateY(-6px);
    }

    .exercise-card h3 {
      margin-bottom: 10px;
      font-size: 20px;
      color: #171615;
    }

    .exercise-card p {
      font-size: 14px;
      color: #bbb;
    }

    footer {
      text-align: center;
      padding: 20px;
      background: #101820;
      font-size: 14px;
      color: #e0cb74;
    }
  </style>
</head>

<body>
  <header>
    <nav class="navigation">
      <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="education.php">Educational</a></li>
        <li><a href="#" id="backButton" class="back-btn">0 Back</a></li>
      </ul>
    </nav>
  </header>

  <main class="education-container">
    <h1>Fitness Education</h1>

    <!-- Search bar -->
    <div class="search-bar">
      <input type="text" id="searchInput" placeholder="Search for exercises..." />
    </div>

    <!-- Category buttons -->
    <div class="categories">
      <button class="category-btn active" data-category="All">All</button>
      <button class="category-btn" data-category="Arms">Arms</button>
      <button class="category-btn" data-category="Abs">Abs</button>
      <button class="category-btn" data-category="Back">Back</button>
      <button class="category-btn" data-category="Chest">Chest</button>
      <button class="category-btn" data-category="Legs">Legs</button>
      <button class="category-btn" data-category="Full Body">Full Body</button>
    </div>

    <!-- Exercise list -->
    <div class="exercise-list" id="exerciseList">
      <a href="../fitness/articles/farmers_carry.html">
        <div class="exercise-card" data-category="Arms">
          <h3>Farmer's Carry (household item)</h3>
          <p>Hold heavy bags/objects and walk.</p>
        </div>
      </a>
      <a href="../fitness/articles/reverse_fly.html">
        <div class="exercise-card" data-category="Arms">
          <h3>Reverse Fly</h3>
          <p>Great for building arm strength and muscle tone.</p>
        </div>
      </a>
      <a href="../fitness/articles/tricep_dips.html">
        <div class="exercise-card" data-category="Arms">
          <h3>Tricep Dips (bed or chair)</h3>
          <p>Hands behind you, bend and straighten elbows.</p>
        </div>
      </a>
      <a href="../fitness/articles/side_plank.html">
        <div class="exercise-card" data-category="Arms">
          <h3>Side Plank</h3>
          <p>Focuses on one arm and obliques.</p>
        </div>
      </a>
      <a href="../fitness/articles/shoulder_taps.html">
        <div class="exercise-card" data-category="Arms">
          <h3>Shoulder Taps</h3>
          <p>In plank, lift one hand to tap the opposite shoulder.</p>
        </div>
      </a>
      <a href="../fitness/articles/door_frame_curls.html">
        <div class="exercise-card" data-category="Arms">
          <h3>Door Frame Curls</h3>
          <p>Hold onto a sturdy door frame and lean back slightly, pull yourself forward.</p>
        </div>
      </a>

      <a href="../fitness/articles/plank.html">
        <div class="exercise-card" data-category="Abs">
          <h3>Plank</h3>
          <p>Core stability exercise for strong abs.</p>
        </div>
      </a>
      <a href="../fitness/articles/russian_twists.html">
        <div class="exercise-card" data-category="Abs">
          <h3>Russian Twists</h3>
          <p>A core exercise that mainly targets your obliques</p>
        </div>
      </a>
      <a href="../fitness/articles/sit-ups.html">
        <div class="exercise-card" data-category="Abs">
          <h3>Sit-Ups</h3>
          <p>Full range, but controlled.</p>
        </div>
      </a>
      <a href="../fitness/articles/flutter_kicks.html">
        <div class="exercise-card" data-category="Abs">
          <h3>Flutter Kicks</h3>
          <p>Small scissor kicks with legs hovering above ground.</p>
        </div>
      </a>
      <a href="../fitness/articles/side_plank_hip_dips.html">
        <div class="exercise-card" data-category="Abs">
          <h3>Side Plank Hip Dips</h3>
          <p>Drop and lift hips in side plank.</p>
        </div>
      </a>
      <a href="../fitness/articles/standing_oblique_crunches.html">
        <div class="exercise-card" data-category="Abs">
          <h3>Standing Oblique Crunches</h3>
          <p>Standing, bring elbow down to meet same-side knee.</p>
        </div>
      </a>

      <a href="../fitness/articles/pull-ups.html">
        <div class="exercise-card" data-category="Back">
          <h3>Pull-Ups</h3>
          <p>Excellent for building back and arm muscles.</p>
        </div>
      </a>
      <a href="../fitness/articles/reverse_snow_angels.html">
        <div class="exercise-card" data-category="Back">
          <h3>Reverse Snow Angels</h3>
          <p>Lie face down, arms on the floor, sweep them out & in (like a snow angel).</p>
        </div>
      </a>
      <a href="../fitness/articles/superman_hold.html">
        <div class="exercise-card" data-category="Back">
          <h3>Superman Hold</h3>
          <p>Lift arms & legs off ground, squeeze back.</p>
        </div>
      </a>
      <a href="../fitness/articles/superman_pull-downs.html">
        <div class="exercise-card" data-category="Back">
          <h3>Superman Pull-Downs</h3>
          <p>In Superman position, pull elbows down toward ribs (like a lat pulldown).</p>
        </div>
      </a>
      <a href="../fitness/articles/back_extension.html">
        <div class="exercise-card" data-category="Back">
          <h3>Back Extensions</h3>
          <p>Lie face down, lift chest slightly, squeeze lower back.</p>
        </div>
      </a>
      <a href="../fitness/articles/cobra_push-ups.html">
        <div class="exercise-card" data-category="Back">
          <h3>Cobra Push-Ups</h3>
          <p>Push chest forward/up while hips stay close to ground (spinal extension).</p>
        </div>
      </a>
      <a href="../fitness/articles/wide_push-ups.html">
        <div class="exercise-card" data-category="Chest">
          <h3>Wide Push-Ups</h3>
          <p>Hands farther apart, increases chest activation.</p>
        </div>
      </a>
      <a href="../fitness/articles/incline_push-ups_chest.html">
        <div class="exercise-card" data-category="Chest">
          <h3>Incline Push-Ups</h3>
          <p>Hands on a raised surface (easier, upper chest).</p>
        </div>
      </a>
      <a href="../fitness/articles/decline_push-ups.html">
        <div class="exercise-card" data-category="Chest">
          <h3>Decline Push-Ups</h3>
          <p>Feet elevated on chair/bench (harder, upper chest focus)</p>
        </div>
      </a>
      <a href="../fitness/articles/diamond_push-ups.html">
        <div class="exercise-card" data-category="Chest">
          <h3>Diamond Push-Ups</h3>
          <p>Hands close together, targets inner chest + triceps.</p>
        </div>
      </a>
      <a href="../fitness/articles/sphinx_push-ups.html">
        <div class="exercise-card" data-category="Chest">
          <h3>Sphinx Push-Ups</h3>
          <p>Start in plank, bend elbows so forearms touch the floor, then push back up (triceps + chest).</p>
        </div>
      </a>
      <a href="../fitness/articles/pike_push-up.html">
        <div class="exercise-card" data-category="Chest">
          <h3>Pike Push-Up</h3>
          <p>Flow from pike down into cobra, chest & shoulders stretch + strength.</p>
        </div>
      </a>
      <a href="../fitness/articles/squats.html">
        <div class="exercise-card" data-category="Legs">
          <h3>Squats</h3>
          <p>Fundamental leg exercise for strength and endurance.</p>
        </div>
      </a>
      <a href="../fitness/articles/wall_sit.html">
        <div class="exercise-card" data-category="Legs">
          <h3>Wall Sit</h3>
          <p>Sit against wall at 90 b0 hold.</p>
        </div>
      </a>
      <a href="../fitness/articles/hip_thrusts.html">
        <div class="exercise-card" data-category="Legs">
          <h3>Hip Thrusts</h3>
          <p>Like glute bridge, but with shoulders elevated (on couch/bed).</p>
        </div>
      </a>
      <a href="../fitness/articles/bulgarian_split_squat.html">
        <div class="exercise-card" data-category="Legs">
          <h3>Bulgarian Split Squat (Elevated)</h3>
          <p>Rear foot on chair/bench.</p>
        </div>
      </a>
      <a href="../fitness/articles/jumping_rope.html">
        <div class="exercise-card" data-category="Legs">
          <h3>Jumping Rope (No Rope)</h3>
          <p>Simulate skipping, staying on toes for endurance.</p>
        </div>
      </a>
      <a href="../fitness/articles/glute_bridges.html">
        <div class="exercise-card" data-category="Legs">
          <h3>Glute Bridges</h3>
          <p>Lie on your back, lift hips.</p>
        </div>
      </a>
      <a href="../fitness/articles/buprees.html">
        <div class="exercise-card" data-category="Full Body">
          <h3>Burpees</h3>
          <p>High intensity full-body workout to boost stamina.</p>
        </div>
      </a>
      <a href="../fitness/articles/squat_thrust.html">
        <div class="exercise-card" data-category="Full Body">
          <h3>Squat Thrusts</h3>
          <p>Like burpees but without the push-up or jump.</p>
        </div>
      </a>
      <a href="../fitness/articles/jumping_jacks.html">
        <div class="exercise-card" data-category="Full Body">
          <h3>Jumping Jacks</h3>
          <p>Simple cardio + mobility.</p>
        </div>
      </a>
      <a href="../fitness/articles/star_jumps.html">
        <div class="exercise-card" data-category="Full Body">
          <h3>Star Jumps</h3>
          <p>Explosive jumping jack variation.</p>
        </div>
      </a>
      <a href="../fitness/articles/bear_crawls.html">
        <div class="exercise-card" data-category="Full Body">
          <h3>Bear Crawls</h3>
          <p>Crawl forward/backward on all fours.</p>
        </div>
      </a>
      <a href="../fitness/articles/burpee_to_broad_jump.html">
        <div class="exercise-card" data-category="Full Body">
          <h3>Burpee to Broad Jump</h3>
          <p>Burpee, then big forward jump.</p>
        </div>
      </a>
    </div>
  </main>

  <footer>
    <p> a9 2025 FitLife WebApp | All rights reserved</p>
  </footer>

  <script>
    const searchInput = document.getElementById("searchInput");
    const categoryBtns = document.querySelectorAll(".category-btn");
    const exerciseCards = document.querySelectorAll(".exercise-card");
    const backButton = document.getElementById("backButton");

    // Back button: always go to homepage
    backButton.addEventListener("click", (e) => {
      e.preventDefault();
      window.location.href = "index.php";
    });

    // Search filter
    searchInput.addEventListener("input", () => {
      const query = searchInput.value.toLowerCase();
      exerciseCards.forEach((card) => {
        const parent = card.closest("a");
        const text = card.textContent.toLowerCase();
        parent.style.display = text.includes(query) ? "" : "none";
      });
    });

    // Category filter
    categoryBtns.forEach((btn) => {
      btn.addEventListener("click", () => {
        categoryBtns.forEach((b) => b.classList.remove("active"));
        btn.classList.add("active");
        const category = btn.dataset.category;

        exerciseCards.forEach((card) => {
          const parent = card.closest("a");
          if (category === "All" || card.dataset.category === category) {
            parent.style.display = "";
          } else {
            parent.style.display = "none";
          }
        });
      });
    });
  </script>
</body>
</html>
