<!DOCTYPE html>
<html>
<head>
    <title>TECHVERA - Technology News</title>
</head>
<body>

<?= view('nav') ?>

<h2>Welcome to TECHVERA</h2>
<p>TECHVERA is a simple technology news website. Here you can read the latest posts about technology.</p>

<img src="https://static.vecteezy.com/system/resources/thumbnails/039/190/521/small/ai-generated-circuit-board-electronic-computer-hardware-technology-free-photo.jpeg" alt="Technology" width="400">

<hr>

<h2>Technology Topics</h2>

<h3>Artificial Intelligence (AI)</h3>
<p>Artificial Intelligence is the ability of computers to do tasks that normally need human thinking, such as understanding language, recognising images and making decisions.</p>

<h3>Space Technology</h3>
<p>Space technology includes rockets, satellites and spacecraft. It is used for communication, weather forecasting, navigation and exploring other planets.</p>

<h3>Cybersecurity</h3>
<p>Cybersecurity is the practice of protecting computers, networks and data from attacks, theft and damage. Strong passwords and regular updates are basic examples.</p>

<h3>Machine Learning (ML)</h3>
<p>Machine Learning is a part of AI where computers learn from data and improve with experience, instead of being programmed with fixed rules.</p>

<hr>

<p>To read the latest posts, visit the <a href="<?= site_url('news') ?>">News</a> page.</p>

</body>
</html>