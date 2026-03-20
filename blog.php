<?php 
$page_title = "Blog & Insights";
require_once 'includes/header.php'; 

// Fetch posts (If there were posts in DB)
try {
    if (isset($pdo) && $pdo) {
        $stmt = $pdo->query("SELECT * FROM blog_posts WHERE status='published' ORDER BY created_at DESC LIMIT 6");
        $posts = $stmt->fetchAll();
    } else {
        $posts = [];
    }
} catch(\Exception $e) {
    $posts = [];
}
?>

    <!-- Page Header -->
    <section class="hero" style="padding-top: 150px; padding-bottom: 80px; text-align: center;">
        <div class="container">
            <h1 style="color: var(--secondary-color);">Crypto <span style="color: var(--accent-color);">Insights</span></h1>
            <p style="color: rgba(255,255,255,0.8); max-width: 600px; margin: 0 auto;">Market analysis, tutorials, and deep-dives into the latest trends in the cryptocurrency space.</p>
        </div>
    </section>

    <!-- Blog Grid -->
    <section class="container" style="padding: 100px 20px;">
        <div class="section-title">
            <h2>Latest Articles</h2>
            <p class="section-subtitle">Stay educated and protected with my most recent publications.</p>
        </div>
        
        <?php if(empty($posts)): ?>
            <div style="text-align:center; padding:50px; background:#fff; border-radius:15px; border:1px dashed var(--border-color);">
                <i class="fas fa-edit" style="font-size:4rem; color:var(--text-muted); margin-bottom:20px;"></i>
                <h3 style="color:var(--text-muted);">No posts published yet.</h3>
                <p>Check back later for market insights and mentorship advice.</p>
            </div>
        <?php else: ?>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
                <?php foreach($posts as $post): ?>
                <div style="background: #fff; border-radius: 15px; overflow: hidden; box-shadow: var(--shadow-sm); border: 1px solid var(--border-color); transition: var(--transition);">
                    <?php if($post['image_url']): ?>
                        <div style="height: 200px; overflow: hidden;">
                            <img src="<?php echo htmlspecialchars($post['image_url']); ?>" alt="Blog Post" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                        </div>
                    <?php else: ?>
                        <div style="height: 200px; background: var(--bg-light); display:flex; justify-content:center; align-items:center;">
                            <i class="fab fa-bitcoin" style="font-size:3rem; color:var(--text-muted);"></i>
                        </div>
                    <?php endif; ?>
                    <div style="padding: 25px;">
                        <span style="font-size: 0.85rem; color: var(--accent-color); font-weight: 600; text-transform: uppercase;">Category</span>
                        <h3 style="margin: 10px 0; font-size: 1.3rem;">
                            <a href="#" style="color: var(--primary-color);"><?php echo htmlspecialchars($post['title']); ?></a>
                        </h3>
                        <p style="color: var(--text-muted); font-size: 0.95rem; margin-bottom: 20px;">
                            <?php echo htmlspecialchars(substr($post['excerpt'] ?? strip_tags($post['content']), 0, 100)); ?>...
                        </p>
                        <a href="#" style="color: var(--primary-color); font-weight: 600; font-size: 0.95rem; border-bottom: 2px solid var(--accent-color); padding-bottom: 2px;">Read Article &rarr;</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

<?php require_once 'includes/footer.php'; ?>
