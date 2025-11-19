<?php

if (isset($_POST['submit_comment'])) {
    try {
        // Basic validation
        if (empty($_POST['commenter_name']) || empty($_POST['comment'])) {
            throw new Exception("Name and comment are required.");
        }

        $stmt = $db->prepare("
            INSERT INTO blog_comments (post_id, commenter_name, commenter_email, comment, approved) 
            VALUES (?, ?, ?, ?, 0)
        ");
        $stmt->execute([
            $_POST['post_id'],
            trim($_POST['commenter_name']),
            $_POST['commenter_email'] ?? null,
            trim($_POST['comment'])
        ]);
        $comment_success = true;
    } catch (Exception $e) {
        $comment_error = "Error submitting comment. Please try again.";
    }
}

$viewing_post = $_GET['post'] ?? null;

if ($viewing_post) {
    $stmt = $db->prepare("SELECT * FROM blog_posts WHERE slug = ? AND published = 1");
    $stmt->execute([$viewing_post]);
    $post = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$post) {
        header('Location: ?page=blog');
        exit;
    }

    $db->prepare("UPDATE blog_posts SET views = views + 1 WHERE id = ?")->execute([$post['id']]);

    $stmt = $db->prepare("
        SELECT * FROM blog_comments 
        WHERE post_id = ? AND approved = 1 
        ORDER BY created_at DESC
    ");
    $stmt->execute([$post['id']]);
    $comments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
    <div class="bg-primary text-white py-16">
        <div class="max-w-7xl mx-auto px-4">
            <a href="?page=blog" class="text-gray-300 hover:text-white mb-4 inline-block">
                <i class="fas fa-arrow-left mr-2"></i>Back to Blog
            </a>
            <h1 class="text-4xl md:text-5xl font-bold mb-4">
                <?= htmlspecialchars($post['title']); ?>
            </h1>
            <div class="flex items-center space-x-4 text-gray-300">
                <span><i class="fas fa-user-shield mr-2"></i><?= htmlspecialchars($post['author']); ?></span>
                <span><i class="fas fa-calendar mr-2"></i><?= date('F d, Y', strtotime($post['created_at'])); ?></span>
                <span><i class="fas fa-eye mr-2"></i><?= number_format($post['views']); ?> views</span>
                <?php if ($post['category']): ?>
                    <span><i class="fas fa-folder mr-2"></i><?= htmlspecialchars($post['category']); ?></span>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <section class="py-16">
        <div class="max-w-4xl mx-auto px-4">
            <?php if (!empty($post['featured_image']) && file_exists($post['featured_image'])): ?>
                <div class="mb-8">
                    <img src="<?= htmlspecialchars($post['featured_image']); ?>" 
                         alt="<?= htmlspecialchars($post['title']); ?>" 
                         class="w-full rounded-lg shadow-lg">
                </div>
            <?php endif; ?>

            <div class="prose max-w-none mb-12">
                <div class="bg-white rounded-lg shadow-lg p-8">
                    <?php if (!empty($post['excerpt'])): ?>
                        <p class="text-lg text-gray-600 font-medium mb-6">
                            <?= htmlspecialchars($post['excerpt']); ?>
                        </p>
                    <?php endif; ?>
                    
                    <div class="text-gray-800 leading-relaxed">
                        <?= nl2br($post['content']); ?>
                    </div>

                    <?php if (!empty($post['tags'])): ?>
                        <div class="mt-8 pt-6 border-t">
                            <div class="flex flex-wrap gap-2">
                                <?php foreach (explode(',', $post['tags']) as $tag): ?>
                                    <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">
                                        #<?= trim($tag); ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                <h3 class="text-2xl font-bold text-primary mb-6">
                    <i class="fas fa-comments mr-2"></i>Discussion (<?= count($comments); ?>)
                </h3>

                <?php if (isset($comment_success)): ?>
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                        <i class="fas fa-check-circle mr-2"></i>
                        Your comment has been submitted and is pending approval.
                    </div>
                <?php elseif (isset($comment_error)): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        <?= htmlspecialchars($comment_error); ?>
                    </div>
                <?php endif; ?>

                <div class="bg-gray-50 rounded-lg p-6 mb-8">
                    <h4 class="text-lg font-semibold text-gray-900 mb-4">Leave a Comment</h4>
                    <form method="POST" class="space-y-4">
                        <input type="hidden" name="post_id" value="<?= $post['id']; ?>">
                        <input type="hidden" name="submit_comment" value="1">

                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Your Name *</label>
                                <input type="text" name="commenter_name" required 
                                       class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-accent bg-white text-black"
                                       placeholder="John Doe">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Email (Optional)</label>
                                <input type="email" name="commenter_email" 
                                       class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-accent bg-white text-black"
                                       placeholder="john@example.com">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Your Comment *</label>
                            <textarea name="comment" rows="4" required 
                                      class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-accent bg-white text-black"
                                      placeholder="Share your thoughts..."></textarea>
                        </div>

                        <div class="flex items-center justify-between">
                            <p class="text-sm text-gray-500">
                                <i class="fas fa-info-circle mr-1"></i>Comments appear after approval.
                            </p>
                            <button type="submit" class="bg-accent hover:bg-blue-600 text-white px-6 py-2 rounded-lg transition">
                                <i class="fas fa-paper-plane mr-2"></i>Submit Comment
                            </button>
                        </div>
                    </form>
                </div>

                <?php if (empty($comments)): ?>
                    <div class="text-center py-8">
                        <i class="fas fa-comment-slash text-4xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500">No comments yet. Be the first!</p>
                    </div>
                <?php else: ?>
                    <div class="space-y-6">
                        <?php foreach ($comments as $comment): ?>
                            <div class="border-l-4 border-accent pl-6 py-4">
                                <h5 class="font-semibold text-gray-900">
                                    <i class="fas fa-user-circle text-gray-400 mr-2"></i>
                                    <?= htmlspecialchars($comment['commenter_name']); ?>
                                </h5>
                                <p class="text-sm text-gray-500">
                                    <?= date('F d, Y \a\t g:i A', strtotime($comment['created_at'])); ?>
                                </p>
                                <p class="text-gray-700 mt-3">
                                    <?= nl2br(htmlspecialchars($comment['comment'])); ?>
                                </p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <?php
            $stmt = $db->prepare("
                SELECT * FROM blog_posts 
                WHERE published = 1 AND id != ? 
                ORDER BY RAND() LIMIT 3
            ");
            $stmt->execute([$post['id']]);
            $related_posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (!empty($related_posts)):
            ?>
                <div class="bg-white rounded-lg shadow-lg p-8">
                    <h3 class="text-2xl font-bold text-primary mb-6">Related Articles</h3>
                    <div class="grid md:grid-cols-3 gap-6">
                        <?php foreach ($related_posts as $related): ?>
                            <a href="?page=blog&post=<?= $related['slug']; ?>" class="group">
                                <div class="bg-gray-50 rounded-lg p-4 hover:shadow-md transition">
                                    <h4 class="font-semibold text-gray-900 group-hover:text-accent transition mb-2">
                                        <?= htmlspecialchars($related['title']); ?>
                                    </h4>
                                    <p class="text-sm text-gray-600">
                                        <?= date('M d, Y', strtotime($related['created_at'])); ?>
                                    </p>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>

<?php
} else {
    $stmt = $db->prepare("SELECT * FROM blog_posts WHERE published = 1 ORDER BY featured DESC, created_at DESC");
    $stmt->execute();
    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $categories = $db->query("
        SELECT DISTINCT category 
        FROM blog_posts 
        WHERE category IS NOT NULL AND published = 1
    ")->fetchAll(PDO::FETCH_COLUMN);
?>
    <div class="bg-primary text-white py-16">
        <div class="max-w-7xl mx-auto px-4">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">Blog & Insights</h1>
            <p class="text-xl text-gray-300">Industry insights and updates from Zenith Admin</p>
        </div>
    </div>

    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4">
            <?php if (!empty($categories)): ?>
                <div class="mb-8 flex flex-wrap gap-2">
                    <button onclick="filterPosts('all')" class="filter-btn active px-4 py-2 rounded-full border border-gray-300 hover:bg-accent hover:text-white transition">
                        All Posts
                    </button>
                    <?php foreach ($categories as $category): ?>
                        <button onclick="filterPosts('<?= htmlspecialchars($category); ?>')" 
                                class="filter-btn px-4 py-2 rounded-full border border-gray-300 hover:bg-accent hover:text-white transition">
                            <?= htmlspecialchars($category); ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if (empty($posts)): ?>
                <div class="text-center py-16 bg-white rounded-lg shadow">
                    <i class="fas fa-newspaper text-6xl text-gray-300 mb-4"></i>
                    <p class="text-secondary text-lg">No blog posts available at the moment.</p>
                    <p class="text-secondary mt-4">Check back soon!</p>
                </div>
            <?php else: ?>

                <?php
                $featured_post = null;
                foreach ($posts as $p) {
                    if (!empty($p['featured'])) {
                        $featured_post = $p;
                        break;
                    }
                }
                if ($featured_post):
                ?>
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden mb-12">
                        <div class="md:flex">
                            <?php if (!empty($featured_post['featured_image']) && file_exists($featured_post['featured_image'])): ?>
                                <div class="md:w-1/2">
                                    <img src="<?= htmlspecialchars($featured_post['featured_image']); ?>" 
                                         alt="<?= htmlspecialchars($featured_post['title']); ?>"
                                         class="w-full h-full object-cover">
                                </div>
                            <?php endif; ?>
                            <div class="<?= !empty($featured_post['featured_image']) ? 'md:w-1/2' : 'w-full'; ?> p-8">
                                <span class="bg-accent text-white px-3 py-1 rounded-full text-sm">Featured</span>
                                <h2 class="text-3xl font-bold text-primary mt-4 mb-3">
                                    <?= htmlspecialchars($featured_post['title']); ?>
                                </h2>
                                <p class="text-gray-600 mb-4">
                                    <?= htmlspecialchars($featured_post['excerpt'] ?? substr(strip_tags($featured_post['content']), 0, 150) . '...'); ?>
                                </p>
                                <div class="flex items-center justify-between">
                                    <div class="text-sm text-gray-500">
                                        <span class="mr-4"><i class="fas fa-user-shield mr-1"></i><?= htmlspecialchars($featured_post['author']); ?></span>
                                        <span><i class="fas fa-calendar mr-1"></i><?= date('M d, Y', strtotime($featured_post['created_at'])); ?></span>
                                    </div>
                                    <a href="?page=blog&post=<?= $featured_post['slug']; ?>" class="text-accent hover:underline font-semibold">
                                        Read More <i class="fas fa-arrow-right ml-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <?php foreach ($posts as $post): 
                        if (!empty($post['featured'])) continue;
                    ?>
                        <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition blog-post-card" 
                             data-category="<?= htmlspecialchars($post['category'] ?? ''); ?>">
                            <?php if (!empty($post['featured_image']) && file_exists($post['featured_image'])): ?>
                                <div class="h-48 overflow-hidden">
                                    <img src="<?= htmlspecialchars($post['featured_image']); ?>" 
                                         alt="<?= htmlspecialchars($post['title']); ?>"
                                         class="w-full h-full object-cover hover:scale-105 transition duration-300">
                                </div>
                            <?php else: ?>
                                <div class="h-48 bg-gradient-to-br from-primary to-accent flex items-center justify-center">
                                    <i class="fas fa-newspaper text-white text-4xl"></i>
                                </div>
                            <?php endif; ?>

                            <div class="p-6">
                                <?php if (!empty($post['category'])): ?>
                                    <span class="text-xs text-accent font-semibold uppercase tracking-wide">
                                        <?= htmlspecialchars($post['category']); ?>
                                    </span>
                                <?php endif; ?>

                                <h3 class="text-xl font-semibold text-primary mb-3 mt-2">
                                    <?= htmlspecialchars($post['title']); ?>
                                </h3>

                                <p class="text-secondary mb-4">
                                    <?= htmlspecialchars($post['excerpt'] ?? substr(strip_tags($post['content']), 0, 100) . '...'); ?>
                                </p>

                                <div class="flex justify-between items-center border-t pt-4">
                                    <div class="text-sm text-gray-500">
                                        <span class="mr-2"><i class="fas fa-user-shield text-xs"></i> <?= htmlspecialchars($post['author']); ?></span>
                                        <span><i class="fas fa-calendar text-xs"></i> <?= date('M d, Y', strtotime($post['created_at'])); ?></span>
                                    </div>
                                    <a href="?page=blog&post=<?= $post['slug']; ?>" class="text-accent hover:underline font-semibold text-sm">
                                        Read More
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <script>
    function filterPosts(category) {
        const posts = document.querySelectorAll('.blog-post-card');
        const buttons = document.querySelectorAll('.filter-btn');
        buttons.forEach(btn => btn.classList.remove('active', 'bg-accent', 'text-white', 'border-accent'));
        event.target.classList.add('active', 'bg-accent', 'text-white', 'border-accent');
        posts.forEach(post => {
            post.style.display = (category === 'all' || post.dataset.category === category) ? 'block' : 'none';
        });
    }
    </script>

    <style>
    .filter-btn.active {
        background-color: #3b82f6;
        color: white;
        border-color: #3b82f6;
    }
    </style>
<?php } ?>
