<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>StudyShala | Student Learning Resource Platform</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header class="site-header">
    <div class="brand">
      <img src="images/hero.jpg" alt="StudyShala logo: stack of blue books" class="logo">
      <div>
        <h1>StudyShala</h1>
        <p>Free learning resources for every student</p>
      </div>
    </div>
    <nav aria-label="Main navigation">
      <ul class="nav-list">
        <li><a href="#home">Home</a></li>
        <li><a href="#courses">Courses</a></li>
        <li><a href="#materials">Study Materials</a></li>
        <li><a href="#media">Video &amp; Audio</a></li>
        <li><a href="#announcements">Announcements</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </nav>
  </header>

  <div class="page">
    <main>
      <section id="home" class="hero">
        <figure>
          <img src="images/hero.jpg" alt="Stack of blue books with the word Learn">
          <figcaption>Learn at your own pace: courses, notes and recordings in one place.</figcaption>
        </figure>
        <div class="hero-text">
          <h2>Welcome to your learning hub</h2>
          <p>StudyShala collects the courses, notes, tutorials and lecture recordings you need for your studies. Pick a course below, download the materials, and revise whenever it suits you.</p>
          <a class="btn" href="#courses">Browse courses</a>
        </div>
      </section>

      <section id="courses">
        <h2>Featured courses</h2>
        <div class="card-grid">
          <article class="card">
            <img src="images/web.jpg" alt="Web development course cover showing HTML and CSS">
            <h3>Web Development Basics</h3>
            <p>Build responsive pages with HTML5, Flexbox and CSS Grid.</p>
            <ul>
              <li>6 modules</li>
              <li>Beginner level</li>
            </ul>
            <a href="https://developer.mozilla.org/en-US/docs/Learn" target="_blank" rel="noopener">Start learning</a>
          </article>
          <article class="card">
            <img src="images/data.jpg" alt="Data structures course cover">
            <h3>Data Structures</h3>
            <p>Arrays, linked lists, stacks, queues and trees explained simply.</p>
            <ul>
              <li>8 modules</li>
              <li>Intermediate level</li>
            </ul>
            <a href="https://www.geeksforgeeks.org/data-structures/" target="_blank" rel="noopener">Start learning</a>
          </article>
          <article class="card">
            <img src="images/db.jpg" alt="Database course cover showing SQL">
            <h3>Databases with SQL</h3>
            <p>Design tables and write queries to store and retrieve data.</p>
            <ul>
              <li>5 modules</li>
              <li>Beginner level</li>
            </ul>
            <a href="https://www.w3schools.com/sql/" target="_blank" rel="noopener">Start learning</a>
          </article>
          <article class="card wide">
            <img src="images/net.jpg" alt="Computer networks course cover">
            <div>
              <h3>Computer