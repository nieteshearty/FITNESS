<?php
// includes/header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Fitness</title>
    <style>
*,
*::before,
*::after {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
    color: #111111; /* near black for text */
    background-color: #f3e3d2; /* warm brown-beige background */
    line-height: 1.6;
}

a {
    text-decoration: none;
    color: inherit;
}

img {
    max-width: 100%;
    display: block;
}

.container {
    width: 90%;
    max-width: 1100px;
    margin: 0 auto;
}

/* Header / Navbar */
.site-header {
    background-color: #111111; /* black header */
    color: #f5efe6; /* beige text */
    padding: 0.75rem 0;
}

.header-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.logo {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-weight: 700;
    font-size: 1.1rem;
}

.logo img {
    height: 36px;
}

.main-nav ul {
    display: flex;
    gap: 1.5rem;
    list-style: none;
}

.main-nav a {
    font-weight: 500;
    color: #f5efe6;
}

.main-nav a:hover {
    color: #d6c7ac; /* lighter beige hover */
}

/* Hero */
.hero {
    color: #f5efe6;
    background-size: cover;
    background-position: center;
    position: relative;
    padding: 5rem 0;
}

.hero::before {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, rgba(0,0,0,0.85), rgba(31,41,55,0.85)); /* black to dark grey */
}

.hero-content {
    position: relative;
    max-width: 600px;
}

.hero h1 {
    font-size: 2.5rem;
    margin-bottom: 1rem;
}

.hero p {
    font-size: 1.1rem;
    margin-bottom: 1.5rem;
}

/* Buttons */
.btn {
    display: inline-block;
    padding: 0.75rem 1.5rem;
    border-radius: 999px;
    font-weight: 600;
    border: none;
    cursor: pointer;
}

.btn-primary {
    background-color: #111111; /* black button */
    color: #f5efe6; /* beige text */
}

.btn-primary:hover {
    background-color: #1f2933; /* dark grey hover */
}

/* Features */
.features {
    background-color: #8b5a2b; /* warm brown section background */
    color: #f9f3e8; /* light text for contrast */
    padding: 3rem 0;
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 2rem;
}

.feature h2 {
    margin-bottom: 0.5rem;
    font-size: 1.25rem;
}

/* Pages */
.page {
    padding: 2.5rem 0;
}

/* Classes */
.classes-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 2rem;
    margin-top: 1.5rem;
}

.class-card {
    background-color: #f8f1e6; /* card beige */
    border-radius: 0.75rem;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
    padding-bottom: 1rem;
}

.class-card h2 {
    margin: 1rem 1rem 0.5rem;
    font-size: 1.2rem;
}

.class-card p {
    margin: 0 1rem 0.75rem;
}

.class-tag {
    display: inline-block;
    margin-left: 1rem;
    padding: 0.25rem 0.75rem;
    border-radius: 999px;
    background-color: #e0d3c0; /* muted beige tag */
    color: #111111;
    font-size: 0.8rem;
}

/* Contact Form */
.contact-form {
    margin-top: 1.5rem;
    max-width: 500px;
}

.form-row {
    margin-bottom: 1rem;
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

label {
    font-weight: 500;
}

input,
textarea {
    padding: 0.65rem 0.75rem;
    border-radius: 0.5rem;
    border: 1px solid #c4b59f;
    font: inherit;
    background-color: #f9fafb;
}

input:focus,
textarea:focus {
    outline: none;
    border-color: #1f2933;
    box-shadow: 0 0 0 1px rgba(31, 41, 51, 0.3);
}

/* Footer */
.site-footer {
    background-color: #111111; /* black footer */
    color: #e5e5e5; /* light grey text */
    padding: 1.5rem 0;
    margin-top: 3rem;
}

.footer-inner {
    text-align: center;
}

/* Responsive */
@media (max-width: 640px) {
    .header-inner {
        flex-direction: column;
        gap: 0.75rem;
    }

    .hero {
        padding: 3.5rem 0;
    }

    .hero h1 {
        font-size: 2rem;
    }
}
    </style>
</head>
<body>
