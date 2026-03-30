<?php
$items = [
    ['img' => 'img/education.jpg', 'title' => 'Education','description' =>'Bachelors in Computer Science'],
    ['img' => 'img/hobby.jpg', 'title' => 'Hobby', 'description' => 'Painting,movies,Hiking'],
    ['img' => 'img/skills.jpg', 'title' => 'Skills','description' => 'Software: Excel (Beginner),
	                  Languages: English (Fluent), Nepali (Native), Hindi (Advanced)
                                    Programming: Python (Beginner), MySQL (Beginner)'],
    ['img' => 'img/projects.jpg', 'title' => 'Classes','description' => 'Principles of Macroeconomics,
	Introduction to Business, Principles of Microeconomics, Organizational Behavior, Database Concepts, 
	Adv Programming Techniques'],
    ['img' => 'img/experience.jpg', 'title' => 'Extra-Curricular Activities','description' => "Member, EU Club (2022–2023): Represented Croatia as Foreign Affairs Minister at SUNY Model European Union Conference
Member, Asian Culture Club (2022–Present)
"]


];
$searchQuery = $_GET['search'] ?? ''; // Get the search query
$filteredItems = array_filter($items, function ($item) use ($searchQuery) {
    return stripos($item['title'], $searchQuery) !== false;
});
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ria Joshi</title>
    <link rel="stylesheet" href="css/ria.css">
</head>
<body>

<div class="header">
    <img src="img/profile.jpg" alt="Profile Picture">
    <h1>Ria Joshi</h1>
    <p>Hi! This is Ria!</p>
</div>

<div class="search-bar">
    <form method="GET">
        <input type="text" name="search" placeholder="Search..." value="<?php echo htmlspecialchars($searchQuery); ?>">
        <button type="submit">Search</button>
    </form>
</div>

<div class="items">
    <?php if (!empty($filteredItems)): ?>
        <?php foreach ($filteredItems as $item): ?>
            <div class="item">
                <img src="<?php echo $item['img']; ?>" alt="<?php echo htmlspecialchars($item['title']); ?>">
                <h3><?php echo htmlspecialchars($item['title']); ?></h3>
                 <p><?php echo htmlspecialchars($item['description']); ?></p>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p style="text-align: center;">No items found</p>
    <?php endif; ?>
</div>

<div class="contact-info">
    <h2>Contact Info</h2>
    <p>Email: joshir@hartwick.edu</p>
    <p>Phone: +123-456-7890</p>
</div>

</body>
</html>

