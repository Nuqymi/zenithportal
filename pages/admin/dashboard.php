<?php
// Handle file uploads for single images (blog, company)
function handleImageUpload($file) {
    $upload_dir = 'uploads/projects/';
    
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    
    $allowed_types = ['image/jpeg', 'image/jpg', 'image/png'];
    $max_size = 5 * 1024 * 1024; // 5MB
    
    if (!in_array($file['type'], $allowed_types)) {
        throw new Exception('Only JPG and PNG files are allowed.');
    }
    
    if ($file['size'] > $max_size) {
        throw new Exception('File size must be less than 5MB.');
    }
    
    $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '.' . $file_extension;
    $filepath = $upload_dir . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return $filepath;
    } else {
        throw new Exception('Failed to upload file.');
    }
}

// Handle multiple image uploads for projects
function handleMultipleImageUpload($files, $project_title) {
    $folder_name = preg_replace('/[^A-Za-z0-9\-]/', '_', strtolower($project_title));
    $upload_dir = 'uploads/projects/' . $folder_name . '/';
    
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    
    $allowed_types = ['image/jpeg', 'image/jpg', 'image/png'];
    $max_size = 5 * 1024 * 1024; // 5MB
    $uploaded_files = [];
    
    $file_count = count($files['name']);
    
    for ($i = 0; $i < $file_count; $i++) {
        if ($files['error'][$i] === UPLOAD_ERR_NO_FILE) {
            continue;
        }
        
        if ($files['error'][$i] !== UPLOAD_ERR_OK) {
            throw new Exception('Error uploading file: ' . $files['name'][$i]);
        }
        
        if (!in_array($files['type'][$i], $allowed_types)) {
            throw new Exception('Only JPG and PNG files are allowed: ' . $files['name'][$i]);
        }
        
        if ($files['size'][$i] > $max_size) {
            throw new Exception('File size must be less than 5MB: ' . $files['name'][$i]);
        }
        
        $file_extension = pathinfo($files['name'][$i], PATHINFO_EXTENSION);
        $filename = $folder_name . '_' . ($i + 1) . '.' . $file_extension;
        $filepath = $upload_dir . $filename;
        
        if (move_uploaded_file($files['tmp_name'][$i], $filepath)) {
            $uploaded_files[] = $filepath;
        } else {
            throw new Exception('Failed to upload file: ' . $files['name'][$i]);
        }
    }
    
    return $uploaded_files;
}

// Get all images for a project
function getProjectImages($image_url) {
    if (empty($image_url)) return [];
    
    $folder_path = dirname($image_url);
    if (!file_exists($folder_path) || !is_dir($folder_path)) {
        return file_exists($image_url) ? [$image_url] : [];
    }
    
    $images = glob($folder_path . '/*.{jpg,jpeg,png,JPG,JPEG,PNG}', GLOB_BRACE);
    return $images ?: [];
}

// Delete project images folder
function deleteProjectImages($project_id, $db) {
    $stmt = $db->prepare("SELECT image_url FROM projects WHERE id = ?");
    $stmt->execute([$project_id]);
    $project = $stmt->fetch();
    
    if ($project && $project['image_url']) {
        $folder_path = dirname($project['image_url']);
        
        if (file_exists($folder_path) && is_dir($folder_path)) {
            $files = glob($folder_path . '/*');
            foreach ($files as $file) {
                if (is_file($file)) {
                    unlink($file);
                }
            }
            rmdir($folder_path);
        }
    }
}

// Handle admin actions
if (isset($_POST['action'])) {
    try {
        switch ($_POST['action']) {
            case 'update_company_info':
                try {
                    if (isset($_POST['company_info']) && is_array($_POST['company_info'])) {
                        $stmt = $db->prepare("
                            INSERT INTO company_info (field_name, field_value) 
                            VALUES (:field_name, :field_value)
                            ON DUPLICATE KEY UPDATE field_value = VALUES(field_value), updated_at = CURRENT_TIMESTAMP
                        ");

                        foreach ($_POST['company_info'] as $field_name => $field_value) {
                            $stmt->execute([
                                ':field_name' => $field_name,
                                ':field_value' => $field_value
                            ]);
                        }
                    }

                    if (isset($_FILES['about_image']) && $_FILES['about_image']['error'] === UPLOAD_ERR_OK) {
                        $upload_dir = 'uploads/company/';
                        if (!file_exists($upload_dir)) {
                            mkdir($upload_dir, 0777, true);
                        }
                        
                        $files = glob($upload_dir . '*');
                        foreach ($files as $file) {
                            if (is_file($file)) {
                                unlink($file);
                            }
                        }
                        
                        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png'];
                        if (in_array($_FILES['about_image']['type'], $allowed_types)) {
                            $file_extension = pathinfo($_FILES['about_image']['name'], PATHINFO_EXTENSION);
                            $filename = 'about_home_img' . '.' . $file_extension;
                            $filepath = $upload_dir . $filename;

                            if (move_uploaded_file($_FILES['about_image']['tmp_name'], $filepath)) {
                                $stmt = $db->prepare("DELETE FROM company_info WHERE field_name = 'about_image'");
                                $stmt->execute();
                                $stmt = $db->prepare("
                                    INSERT INTO company_info (field_name, field_value) 
                                    VALUES ('about_image', :file) 
                                    ON DUPLICATE KEY UPDATE field_value = VALUES(field_value), updated_at = CURRENT_TIMESTAMP
                                ");
                                $stmt->execute([':file' => $filepath]);
                            } else {
                                throw new Exception("Image upload failed — could not move file.");
                            }
                        } else {
                            throw new Exception("Invalid file type: " . $_FILES['about_image']['type']);
                        }
                    }

                    $success_message = "✅ Company information updated successfully!";
                } catch (PDOException $pdoEx) {
                    error_log("DB ERROR (update_company_info): " . $pdoEx->getMessage());
                    $error_message = "❌ Database error while updating company info: " . $pdoEx->getMessage();
                } catch (Exception $ex) {
                    error_log("APP ERROR (update_company_info): " . $ex->getMessage());
                    $error_message = "❌ Application error: " . $ex->getMessage();
                }
                break;

            //  Multiple image upload for add_project
            case 'add_project':
                $uploaded_images = [];
                
                if (isset($_FILES['project_images']) && !empty($_FILES['project_images']['name'][0])) {
                    $uploaded_images = handleMultipleImageUpload($_FILES['project_images'], $_POST['title']);
                }
                
                $primary_image = !empty($uploaded_images) ? $uploaded_images[0] : null;
                
                $state = $_POST['state'];
                $description = $_POST['description'];
                $full_description = $state;
                if (!empty($description)) {
                    $full_description .= " - " . $description;
                }
                
                $stmt = $db->prepare("INSERT INTO projects (title, description, category, status, image_url) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$_POST['title'], $full_description, $_POST['category'], $_POST['status'], $primary_image]);
                
                $success_message = "Project added successfully with " . count($uploaded_images) . " image(s)!";
                break;

            // UPDATED: Multiple image upload for edit_project
            case 'edit_project':
                $uploaded_images = [];
                $primary_image = $_POST['existing_image'];
                
                if (isset($_FILES['project_images']) && !empty($_FILES['project_images']['name'][0])) {
                    if ($_POST['existing_image']) {
                        $old_folder = dirname($_POST['existing_image']);
                        if (file_exists($old_folder) && is_dir($old_folder)) {
                            $files = glob($old_folder . '/*');
                            foreach ($files as $file) {
                                if (is_file($file)) unlink($file);
                            }
                            rmdir($old_folder);
                        }
                    }
                    
                    $uploaded_images = handleMultipleImageUpload($_FILES['project_images'], $_POST['title']);
                    $primary_image = !empty($uploaded_images) ? $uploaded_images[0] : $primary_image;
                }
                
                $state = $_POST['state'];
                $description = $_POST['description'];
                $full_description = $state;
                if (!empty($description)) {
                    $full_description .= " - " . $description;
                }
                
                $stmt = $db->prepare("UPDATE projects SET title = ?, description = ?, category = ?, status = ?, image_url = ? WHERE id = ?");
                $stmt->execute([$_POST['title'], $full_description, $_POST['category'], $_POST['status'], $primary_image, $_POST['project_id']]);
                
                $success_message = "Project updated successfully!";
                break;
                
            case 'update_inquiry_status':
                $stmt = $db->prepare("UPDATE inquiries SET status = ? WHERE id = ?");
                $stmt->execute([$_POST['status'], $_POST['inquiry_id']]);
                $success_message = "Inquiry status updated!";
                break;
                
            case 'add_service':
                $stmt = $db->prepare("INSERT INTO services (title, description, category, icon) VALUES (?, ?, ?, ?)");
                $stmt->execute([$_POST['title'], $_POST['description'], $_POST['category'], $_POST['icon']]);
                $success_message = "Service added successfully!";
                break;

            case 'edit_service':
                $stmt = $db->prepare("UPDATE services SET title = ?, description = ?, category = ?, icon = ? WHERE id = ?");
                $stmt->execute([$_POST['title'], $_POST['description'], $_POST['category'], $_POST['icon'], $_POST['service_id']]);
                $success_message = "Service updated successfully!";
                break;

            // UPDATED: Delete entire project folder
            case 'delete_project':
                deleteProjectImages($_POST['project_id'], $db);
                
                $stmt = $db->prepare("DELETE FROM projects WHERE id = ?");
                $stmt->execute([$_POST['project_id']]);
                $success_message = "Project and all images deleted successfully!";
                break;

            case 'delete_service':
                $stmt = $db->prepare("DELETE FROM services WHERE id = ?");
                $stmt->execute([$_POST['service_id']]);
                $success_message = "Service deleted successfully!";
                break;

            case 'add_faq':
                $stmt = $db->prepare("INSERT INTO chatbot_faqs (question, answer, category, active) VALUES (?, ?, ?, ?)");
                $stmt->execute([$_POST['question'], $_POST['answer'], $_POST['category'], isset($_POST['active']) ? 1 : 0]);
                $success_message = "FAQ added successfully!";
                break;

            case 'edit_faq':
                $stmt = $db->prepare("UPDATE chatbot_faqs SET question = ?, answer = ?, category = ?, active = ? WHERE id = ?");
                $stmt->execute([$_POST['question'], $_POST['answer'], $_POST['category'], isset($_POST['active']) ? 1 : 0, $_POST['faq_id']]);
                $success_message = "FAQ updated successfully!";
                break;

            case 'delete_faq':
                $stmt = $db->prepare("DELETE FROM chatbot_faqs WHERE id = ?");
                $stmt->execute([$_POST['faq_id']]);
                $success_message = "FAQ deleted successfully!";
                break;
            
            case 'add_blog_post':
                try {
                    $featured_image = null;
                    if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
                        $featured_image = handleImageUpload($_FILES['featured_image']);
                    }
                    
                    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $_POST['title'])));
                    
                    $stmt = $db->prepare("INSERT INTO blog_posts (title, slug, excerpt, content, category, tags, featured_image, published, featured, author) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([
                        $_POST['title'], 
                        $slug,
                        $_POST['excerpt'], 
                        $_POST['content'], 
                        $_POST['category'],
                        $_POST['tags'] ?? '',
                        $featured_image,
                        isset($_POST['published']) ? 1 : 0,
                        isset($_POST['featured']) ? 1 : 0,
                        'Zenith Admin'
                    ]);
                    $success_message = "Blog post added successfully!";
                } catch (Exception $e) {
                    $error_message = "Error adding blog post: " . $e->getMessage();
                }
                break;

            case 'edit_blog_post':
                try {
                    $featured_image = $_POST['existing_featured_image'];
                    if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
                        $featured_image = handleImageUpload($_FILES['featured_image']);
                        if ($_POST['existing_featured_image'] && file_exists($_POST['existing_featured_image'])) {
                            unlink($_POST['existing_featured_image']);
                        }
                    }
                    
                    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $_POST['title'])));
                    
                    $stmt = $db->prepare("UPDATE blog_posts SET title = ?, slug = ?, excerpt = ?, content = ?, category = ?, tags = ?, featured_image = ?, published = ?, featured = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
                    $stmt->execute([
                        $_POST['title'],
                        $slug,
                        $_POST['excerpt'],
                        $_POST['content'],
                        $_POST['category'],
                        $_POST['tags'] ?? '',
                        $featured_image,
                        isset($_POST['published']) ? 1 : 0,
                        isset($_POST['featured']) ? 1 : 0,
                        $_POST['post_id']
                    ]);
                    $success_message = "Blog post updated successfully!";
                } catch (Exception $e) {
                    $error_message = "Error updating blog post: " . $e->getMessage();
                }
                break;

            case 'delete_blog_post':
                try {
                    $stmt = $db->prepare("SELECT featured_image FROM blog_posts WHERE id = ?");
                    $stmt->execute([$_POST['post_id']]);
                    $post = $stmt->fetch();
                    
                    if ($post && $post['featured_image'] && file_exists($post['featured_image'])) {
                        unlink($post['featured_image']);
                    }
                    
                    $stmt = $db->prepare("DELETE FROM blog_posts WHERE id = ?");
                    $stmt->execute([$_POST['post_id']]);
                    $success_message = "Blog post deleted successfully!";
                } catch (Exception $e) {
                    $error_message = "Error deleting blog post: " . $e->getMessage();
                }
                break;

            case 'moderate_comment':
                try {
                    $stmt = $db->prepare("UPDATE blog_comments SET approved = ? WHERE id = ?");
                    $stmt->execute([$_POST['approved'], $_POST['comment_id']]);
                    $success_message = "Comment moderation updated!";
                } catch (Exception $e) {
                    $error_message = "Error moderating comment: " . $e->getMessage();
                }
                break;

            case 'delete_comment':
                try {
                    $stmt = $db->prepare("DELETE FROM blog_comments WHERE id = ?");
                    $stmt->execute([$_POST['comment_id']]);
                    $success_message = "Comment deleted successfully!";
                } catch (Exception $e) {
                    $error_message = "Error deleting comment: " . $e->getMessage();
                }
                break;

            case 'add_blog_category':
                try {
                    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $_POST['name'])));
                    $stmt = $db->prepare("INSERT INTO blog_categories (name, slug, description) VALUES (?, ?, ?)");
                    $stmt->execute([$_POST['name'], $slug, $_POST['description']]);
                    $success_message = "Category added successfully!";
                } catch (Exception $e) {
                    $error_message = "Error adding category: " . $e->getMessage();
                }
                break;
        }
    } catch (Exception $e) {
        $error_message = $e->getMessage();
    }
}

// Get dashboard data
$total_inquiries = $db->query("SELECT COUNT(*) FROM inquiries")->fetchColumn();
$total_projects = $db->query("SELECT COUNT(*) FROM projects")->fetchColumn();
$active_services = $db->query("SELECT COUNT(*) FROM services")->fetchColumn();
$pending_inquiries = $db->query("SELECT COUNT(*) FROM inquiries WHERE status = 'new'")->fetchColumn();
$active_faqs = $db->query("SELECT COUNT(*) FROM chatbot_faqs WHERE active = 1")->fetchColumn();
$total_blog_posts = $db->query("SELECT COUNT(*) FROM blog_posts")->fetchColumn();
$published_posts = $db->query("SELECT COUNT(*) FROM blog_posts WHERE published = 1")->fetchColumn();
$pending_comments = $db->query("SELECT COUNT(*) FROM blog_comments WHERE approved = 0")->fetchColumn();

$recent_inquiries = $db->query("SELECT * FROM inquiries ORDER BY created_at DESC LIMIT 5")->fetchAll();
$admin_section = $_GET['section'] ?? 'dashboard';
?>


<div class="min-h-screen bg-gray-100">
    <div class="flex">
        <!-- Sidebar -->
        <div class="w-64 bg-primary text-white min-h-screen">
            <div class="p-4">
                <h2 class="text-xl font-bold">ZENITH ADMIN</h2>
                <p class="text-sm text-gray-300">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></p>
            </div>
            <nav class="mt-8">
                <a href="?page=admin&section=dashboard" class="block px-4 py-2 hover:bg-gray-700 <?php echo $admin_section === 'dashboard' ? 'bg-gray-700' : ''; ?>">
                    <i class="fas fa-tachometer-alt mr-3"></i>Dashboard
                </a>
                <a href="?page=admin&section=inquiries" class="block px-4 py-2 hover:bg-gray-700 <?php echo $admin_section === 'inquiries' ? 'bg-gray-700' : ''; ?>">
                    <i class="fas fa-envelope mr-3"></i>Inquiries
                    <?php if ($pending_inquiries > 0): ?>
                        <span class="bg-red-500 text-white text-xs px-2 py-1 rounded-full float-right"><?php echo $pending_inquiries; ?></span>
                    <?php endif; ?>
                </a>
                <a href="?page=admin&section=projects" class="block px-4 py-2 hover:bg-gray-700 <?php echo $admin_section === 'projects' ? 'bg-gray-700' : ''; ?>">
                    <i class="fas fa-building mr-3"></i>Projects
                </a>
                <a href="?page=admin&section=services" class="block px-4 py-2 hover:bg-gray-700 <?php echo $admin_section === 'services' ? 'bg-gray-700' : ''; ?>">
                    <i class="fas fa-cogs mr-3"></i>Services
                </a>
                <a href="?page=admin&section=blog" class="block px-4 py-2 hover:bg-gray-700 <?php echo $admin_section === 'blog' ? 'bg-gray-700' : ''; ?>">
                    <i class="fas fa-blog mr-3"></i>Blog
                    <?php if ($pending_comments > 0): ?>
                        <span class="bg-yellow-500 text-white text-xs px-2 py-1 rounded-full float-right"><?php echo $pending_comments; ?></span>
                    <?php endif; ?>
                </a>
                <a href="?page=admin&section=company" class="block px-4 py-2 hover:bg-gray-700 <?php echo $admin_section === 'company' ? 'bg-gray-700' : ''; ?>">
                    <i class="fas fa-info-circle mr-3"></i>Company Info
                </a>
                <div class="mt-8 px-4">
                    <a href="?page=home" class="block text-center bg-accent hover:bg-blue-600 text-white py-2 rounded transition">
                        <i class="fas fa-external-link-alt mr-2"></i>View Website
                    </a>
                </div>
            </nav>
        </div>
        
        <!-- Main Content -->
        <div class="flex-1 p-8">
            <?php if (isset($success_message)): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                <i class="fas fa-check-circle mr-2"></i>
                <?php echo htmlspecialchars($success_message); ?>
            </div>
            <?php endif; ?>

            <?php if (isset($error_message)): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                <i class="fas fa-exclamation-triangle mr-2"></i>
                <?php echo htmlspecialchars($error_message); ?>
            </div>
            <?php endif; ?>

            <?php if ($admin_section === 'dashboard'): ?>
            <!-- Dashboard Overview -->
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-primary">Admin Dashboard</h1>
                    <p class="text-secondary">Welcome back! Here's an overview of your portal activity.</p>
                </div>
                <?php date_default_timezone_set('Asia/Kuala_Lumpur'); ?>
                <div class="text-right text-sm text-gray-500">
                    Last login: <?php echo date('M d, Y h:i A'); ?>
                </div>
            </div>
            
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-5 gap-6 mb-8">
                <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-secondary">Pending Inquiries</p>
                            <p class="text-3xl font-bold text-primary"><?php echo $pending_inquiries; ?></p>
                            <p class="text-xs text-red-600 mt-1">Requires attention</p>
                        </div>
                        <div class="bg-red-100 p-3 rounded-full">
                            <i class="fas fa-envelope text-red-600 text-xl"></i>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-secondary">Total Projects</p>
                            <p class="text-3xl font-bold text-primary"><?php echo $total_projects; ?></p>
                            <p class="text-xs text-blue-600 mt-1">Portfolio items</p>
                        </div>
                        <div class="bg-blue-100 p-3 rounded-full">
                            <i class="fas fa-building text-blue-600 text-xl"></i>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-secondary">Active Services</p>
                            <p class="text-3xl font-bold text-primary"><?php echo $active_services; ?></p>
                            <p class="text-xs text-green-600 mt-1">Service offerings</p>
                        </div>
                        <div class="bg-green-100 p-3 rounded-full">
                            <i class="fas fa-cogs text-green-600 text-xl"></i>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-secondary">Active FAQs</p>
                            <p class="text-3xl font-bold text-primary"><?php echo $active_faqs; ?></p>
                            <p class="text-xs text-purple-600 mt-1">Bot responses</p>
                        </div>
                        <div class="bg-purple-100 p-3 rounded-full">
                            <i class="fas fa-robot text-purple-600 text-xl"></i>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-secondary">Total Inquiries</p>
                            <p class="text-3xl font-bold text-primary"><?php echo $total_inquiries; ?></p>
                            <p class="text-xs text-orange-600 mt-1">All time</p>
                        </div>
                        <div class="bg-orange-100 p-3 rounded-full">
                            <i class="fas fa-chart-bar text-orange-600 text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Recent Inquiries -->
                <div class="bg-white rounded-lg shadow">
                    <div class="p-6 border-b">
                        <div class="flex justify-between items-center">
                            <h3 class="text-lg font-semibold text-primary">Recent Inquiries</h3>
                            <a href="?page=admin&section=inquiries" class="text-accent hover:underline">View All</a>
                        </div>
                    </div>
                    <div class="p-6">
                        <?php if (empty($recent_inquiries)): ?>
                            <p class="text-gray-500 text-center py-8">No inquiries yet.</p>
                        <?php else: ?>
                            <?php foreach ($recent_inquiries as $inquiry): ?>
                            <div class="flex justify-between items-center py-3 border-b last:border-b-0">
                                <div>
                                    <p class="font-semibold text-primary"><?php echo htmlspecialchars($inquiry['name']); ?></p>
                                    <p class="text-sm text-secondary"><?php echo htmlspecialchars($inquiry['project_type']); ?></p>
                                    <p class="text-xs text-gray-500"><?php echo date('M d, H:i', strtotime($inquiry['created_at'])); ?></p>
                                </div>
                                <span class="bg-<?php echo $inquiry['status'] === 'new' ? 'red' : ($inquiry['status'] === 'pending' ? 'yellow' : 'green'); ?>-100 text-<?php echo $inquiry['status'] === 'new' ? 'red' : ($inquiry['status'] === 'pending' ? 'yellow' : 'green'); ?>-800 px-2 py-1 rounded text-xs">
                                    <?php echo ucfirst($inquiry['status']); ?>
                                </span>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Quick Actions -->
                <div class="bg-white rounded-lg shadow">
                    <div class="p-6 border-b">
                        <h3 class="text-lg font-semibold text-primary">Quick Actions</h3>
                    </div>
                    <div class="p-6 space-y-4">
                        <a href="?page=admin&section=projects" class="flex items-center p-4 border rounded-lg hover:bg-gray-50 transition">
                            <i class="fas fa-plus text-accent mr-3"></i>
                            <div>
                                <span class="font-semibold">Add New Project</span>
                                <p class="text-sm text-gray-500">Showcase your latest work</p>
                            </div>
                        </a>
                        <a href="?page=admin&section=services" class="flex items-center p-4 border rounded-lg hover:bg-gray-50 transition">
                            <i class="fas fa-edit text-accent mr-3"></i>
                            <div>
                                <span class="font-semibold">Manage Services</span>
                                <p class="text-sm text-gray-500">Update service offerings</p>
                            </div>
                        </a>
                        <a href="?page=admin&section=company" class="flex items-center p-4 border rounded-lg hover:bg-gray-50 transition">
                            <i class="fas fa-info-circle text-accent mr-3"></i>
                            <div>
                                <span class="font-semibold">Update Company Info</span>
                                <p class="text-sm text-gray-500">Modify contact details</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
            

            <?php elseif ($admin_section === 'inquiries'): ?>
            <!-- Inquiries Management -->
            <div class="flex justify-between items-center mb-8">
                <h1 class="text-3xl font-bold text-primary">Manage Inquiries</h1>
                <div class="bg-white px-4 py-2 rounded-lg shadow">
                    <span class="text-sm text-gray-600">Total: <?php echo $total_inquiries; ?></span>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contact</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Project Details</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php
                            $all_inquiries = $db->query("SELECT * FROM inquiries ORDER BY created_at DESC")->fetchAll();
                            foreach ($all_inquiries as $inquiry): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div>
                                        <p class="font-semibold text-gray-900"><?php echo htmlspecialchars($inquiry['name']); ?></p>
                                        <p class="text-sm text-gray-600"><?php echo htmlspecialchars($inquiry['email']); ?></p>
                                        <?php if ($inquiry['phone']): ?>
                                        <p class="text-sm text-gray-600"><?php echo htmlspecialchars($inquiry['phone']); ?></p>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div>
                                        <p class="font-medium text-gray-900"><?php echo htmlspecialchars($inquiry['project_type']); ?></p>
                                        <?php if ($inquiry['location']): ?>
                                        <p class="text-sm text-gray-600"><i class="fas fa-map-marker-alt mr-1"></i><?php echo htmlspecialchars($inquiry['location']); ?></p>
                                        <?php endif; ?>
                                        <?php if ($inquiry['message']): ?>
                                        <p class="text-sm text-gray-600 mt-1"><?php echo htmlspecialchars(substr($inquiry['message'], 0, 100)); ?><?php echo strlen($inquiry['message']) > 100 ? '...' : ''; ?></p>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <form method="POST" class="inline">
                                        <input type="hidden" name="action" value="update_inquiry_status">
                                        <input type="hidden" name="inquiry_id" value="<?php echo $inquiry['id']; ?>">
                                        <select name="status" onchange="this.form.submit()" class="text-xs rounded px-2 py-1 border focus:ring-2 focus:ring-accent bg-white text-black">
                                            <option value="new" <?php echo $inquiry['status'] === 'new' ? 'selected' : ''; ?>>New</option>
                                            <option value="pending" <?php echo $inquiry['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                            <option value="responded" <?php echo $inquiry['status'] === 'responded' ? 'selected' : ''; ?>>Responded</option>
                                        </select>
                                    </form>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    <?php echo date('M d, Y', strtotime($inquiry['created_at'])); ?><br>
                                    <span class="text-xs"><?php echo date('H:i', strtotime($inquiry['created_at'])); ?></span>
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <div class="flex flex-col space-y-2">
                                        <!-- Contact Actions -->
                                        <?php if ($inquiry['phone'] || $inquiry['email']): ?>
                                        <div class="flex space-x-3">
                                            <?php if (!empty($inquiry['phone'])): ?>
                                            <a href="https://wa.me/<?php echo preg_replace('/\D/', '', $inquiry['phone']); ?>" 
                                               target="_blank" 
                                               class="text-green-600 hover:underline flex items-center">
                                                <i class="fab fa-whatsapp mr-1"></i>WhatsApp
                                            </a>
                                            <?php endif; ?>

                                          <?php if (!empty($inquiry['email'])): ?>
                                            <a href="mailto:<?php echo htmlspecialchars($inquiry['email']); ?>" 
                                            class="text-red-600 hover:underline flex items-center">
                                                <i class="fas fa-envelope mr-1"></i>Email
                                            </a>
                                        <?php endif; ?>
                                        </div>
                                        <?php else: ?>
                                        <span class="text-gray-400 italic">No contact info</span>
                                        <?php endif; ?>
                                        
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>


            <?php elseif ($admin_section === 'projects'): ?>
            <!-- Projects Management -->
            <div class="flex justify-between items-center mb-8">
                <h1 class="text-3xl font-bold text-primary">Manage Projects</h1>
                <button onclick="toggleModal('addProjectModal')" class="bg-accent hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition">
                    <i class="fas fa-plus mr-2"></i>Add New Project
                </button>
            </div>
            
            <!-- UPDATED: Projects Grid with Image Slider -->
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php
                $all_projects = $db->query("SELECT * FROM projects ORDER BY created_at DESC")->fetchAll();
                foreach ($all_projects as $project): 
                    $project_images = getProjectImages($project['image_url']);
                    $image_count = count($project_images);
                ?>
                <div class="bg-white rounded-lg shadow overflow-hidden hover:shadow-lg transition">
                    <div class="h-48 bg-gray-200 flex items-center justify-center relative">
                        <?php if (!empty($project_images)): ?>
                            <!-- Image Slider -->
                            <div class="image-slider w-full h-full relative" id="slider-<?php echo $project['id']; ?>">
                                <?php foreach ($project_images as $index => $image): ?>
                                    <img src="<?php echo htmlspecialchars($image); ?>" 
                                         alt="<?php echo htmlspecialchars($project['title']); ?>" 
                                         class="slider-image w-full h-full object-cover absolute top-0 left-0 transition-opacity duration-300 <?php echo $index === 0 ? 'opacity-100' : 'opacity-0'; ?>"
                                         data-index="<?php echo $index; ?>">
                                <?php endforeach; ?>
                                
                                <?php if ($image_count > 1): ?>
                                    <!-- Navigation Arrows -->
                                    <button onclick="navigateSlider(<?php echo $project['id']; ?>, -1)" 
                                            class="slider-nav absolute left-2 top-1/2 -translate-y-1/2 bg-black bg-opacity-50 text-white w-8 h-8 rounded-full hover:bg-opacity-75 transition">
                                        <i class="fas fa-chevron-left text-sm"></i>
                                    </button>
                                    <button onclick="navigateSlider(<?php echo $project['id']; ?>, 1)" 
                                            class="slider-nav absolute right-2 top-1/2 -translate-y-1/2 bg-black bg-opacity-50 text-white w-8 h-8 rounded-full hover:bg-opacity-75 transition">
                                        <i class="fas fa-chevron-right text-sm"></i>
                                    </button>
                                    
                                    <!-- Image Counter -->
                                    <div class="absolute bottom-2 right-2 bg-black bg-opacity-50 text-white text-xs px-2 py-1 rounded">
                                        <i class="fas fa-images mr-1"></i>
                                        <span class="slider-counter"><?php echo $image_count; ?></span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php else: ?>
                            <span class="text-gray-500"><i class="fas fa-image text-3xl"></i></span>
                        <?php endif; ?>
                    </div>
                    <div class="p-4">
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="font-semibold text-gray-900"><?php echo htmlspecialchars($project['title']); ?></h3>
                            <span class="bg-<?php echo $project['status'] === 'completed' ? 'green' : ($project['status'] === 'ongoing' ? 'blue' : 'yellow'); ?>-100 text-<?php echo $project['status'] === 'completed' ? 'green' : ($project['status'] === 'ongoing' ? 'blue' : 'yellow'); ?>-800 px-2 py-1 rounded text-xs">
                                <?php echo ucfirst($project['status']); ?>
                            </span>
                        </div>
                        <p class="text-sm text-gray-600 mb-3"><?php echo htmlspecialchars(substr($project['description'], 0, 100)); ?><?php echo strlen($project['description']) > 100 ? '...' : ''; ?></p>
                        <p class="text-xs text-gray-500 mb-3">
                            <i class="fas fa-folder mr-1"></i>Category: <?php echo htmlspecialchars($project['category']); ?>
                            <span class="ml-2"><i class="fas fa-images mr-1"></i><?php echo $image_count; ?> image(s)</span>
                        </p>
                        <div class="flex justify-between items-center">
                            <span class="text-xs text-gray-500"><?php echo date('M d, Y', strtotime($project['created_at'])); ?></span>
                            <div class="space-x-2">
                                <button onclick="editProject(<?php echo htmlspecialchars(json_encode($project)); ?>)" class="text-blue-600 hover:text-blue-800">
                                    <i class="fas fa-edit text-sm"></i>
                                </button>
                                <form method="POST" onsubmit="return confirm('Are you sure you want to delete this project and all its images?')" class="inline">
                                    <input type="hidden" name="action" value="delete_project">
                                    <input type="hidden" name="project_id" value="<?php echo $project['id']; ?>">
                                    <button type="submit" class="text-red-600 hover:text-red-800">
                                        <i class="fas fa-trash text-sm"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <!-- UPDATED: Add Project Modal with Multiple Image Upload -->
            <div id="addProjectModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
                <div class="bg-white rounded-lg p-6 w-full max-w-md mx-4 max-h-[90vh] overflow-y-auto">
                    <h3 class="text-lg font-semibold mb-4 text-gray-900">Add New Project</h3>
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="add_project">
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-2 text-gray-900">Project Title</label>
                            <input type="text" name="title" required class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-accent bg-white text-black">
                            <p class="text-xs text-gray-500 mt-1">This will be used as the folder name for images</p>
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-2 text-gray-900">State</label>
                            <select name="state" required class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-accent bg-white text-black">
                                <option value="">Select State</option>
                                <option value="Johor">Johor</option>
                                <option value="Kedah">Kedah</option>
                                <option value="Kelantan">Kelantan</option>
                                <option value="Kuala Lumpur">Kuala Lumpur</option>
                                <option value="Labuan">Labuan</option>
                                <option value="Melaka">Melaka</option>
                                <option value="Negeri Sembilan">Negeri Sembilan</option>
                                <option value="Pahang">Pahang</option>
                                <option value="Penang">Penang</option>
                                <option value="Perak">Perak</option>
                                <option value="Perlis">Perlis</option>
                                <option value="Putrajaya">Putrajaya</option>
                                <option value="Sabah">Sabah</option>
                                <option value="Sarawak">Sarawak</option>
                                <option value="Selangor">Selangor</option>
                                <option value="Terengganu">Terengganu</option>
                            </select>
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-2 text-gray-900">Description</label>
                            <textarea name="description" rows="3" placeholder="Additional project details..." class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-accent bg-white text-black"></textarea>
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-2 text-gray-900">Category</label>
                            <select name="category" required class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-accent bg-white text-black">
                                <option value="">Select Category</option>
                                <option value="residential">Residential</option>
                                <option value="commercial">Commercial</option>
                                <option value="station">Station</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-2 text-gray-900">Status</label>
                            <select name="status" class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-accent bg-white text-black">
                                <option value="upcoming">Upcoming</option>
                                <option value="ongoing">Ongoing</option>
                                <option value="completed">Completed</option>
                            </select>
                        </div>
                        
                        <!-- UPDATED: Multiple Image Upload -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-2 text-gray-900">Project Images (JPG/PNG only)</label>
                            <input type="file" 
                                   name="project_images[]" 
                                   accept=".jpg,.jpeg,.png" 
                                   multiple 
                                   class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-accent bg-white text-black"
                                   onchange="previewMultipleImages(this)">
                            <p class="text-xs text-gray-500 mt-1">You can select multiple images. Maximum 5MB per file.</p>
                            
                            <!-- Image Preview Container -->
                            <div id="imagePreviewContainer" class="mt-3 grid grid-cols-3 gap-2 hidden"></div>
                        </div>
                        
                        <div class="flex justify-end space-x-3">
                            <button type="button" onclick="toggleModal('addProjectModal')" class="px-4 py-2 border rounded-lg hover:bg-gray-50 text-black">Cancel</button>
                            <button type="submit" class="px-4 py-2 bg-accent text-white rounded-lg hover:bg-blue-600">Add Project</button>
                        </div>
                    </form>
                </div>
            </div>


            <!-- UPDATED: Edit Project Modal with Multiple Image Upload -->
            <div id="editProjectModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
                <div class="bg-white rounded-lg p-6 w-full max-w-md mx-4 max-h-[90vh] overflow-y-auto">
                    <h3 class="text-lg font-semibold mb-4 text-gray-900">Edit Project</h3>
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="edit_project">
                        <input type="hidden" name="project_id" id="edit_project_id">
                        <input type="hidden" name="existing_image" id="edit_existing_image">
                        
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-2 text-gray-900">Project Title</label>
                            <input type="text" name="title" id="edit_title" required class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-accent bg-white text-black">
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-2 text-gray-900">State</label>
                            <select name="state" id="edit_state" required class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-accent bg-white text-black">
                                <option value="">Select State</option>
                                <option value="Johor">Johor</option>
                                <option value="Kedah">Kedah</option>
                                <option value="Kelantan">Kelantan</option>
                                <option value="Kuala Lumpur">Kuala Lumpur</option>
                                <option value="Labuan">Labuan</option>
                                <option value="Melaka">Melaka</option>
                                <option value="Negeri Sembilan">Negeri Sembilan</option>
                                <option value="Pahang">Pahang</option>
                                <option value="Penang">Penang</option>
                                <option value="Perak">Perak</option>
                                <option value="Perlis">Perlis</option>
                                <option value="Putrajaya">Putrajaya</option>
                                <option value="Sabah">Sabah</option>
                                <option value="Sarawak">Sarawak</option>
                                <option value="Selangor">Selangor</option>
                                <option value="Terengganu">Terengganu</option>
                            </select>
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-2 text-gray-900">Description</label>
                            <textarea name="description" id="edit_description" rows="3" placeholder="Additional project details..." class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-accent bg-white text-black"></textarea>
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-2 text-gray-900">Category</label>
                            <select name="category" id="edit_category" required class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-accent bg-white text-black">
                                <option value="residential">Residential</option>
                                <option value="commercial">Commercial</option>
                                <option value="station">Station</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-2 text-gray-900">Status</label>
                            <select name="status" id="edit_status" class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-accent bg-white text-black">
                                <option value="upcoming">Upcoming</option>
                                <option value="ongoing">Ongoing</option>
                                <option value="completed">Completed</option>
                            </select>
                        </div>
                        
                        <!-- UPDATED: Multiple Image Upload for Edit -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-2 text-gray-900">Replace All Images (Optional)</label>
                            <input type="file" 
                                   name="project_images[]" 
                                   accept=".jpg,.jpeg,.png" 
                                   multiple 
                                   class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-accent bg-white text-black"
                                   onchange="previewMultipleImages(this, 'edit')">
                            <p class="text-xs text-gray-500 mt-1">Leave empty to keep current images. Uploading new images will replace all existing ones.</p>
                            
                            <!-- Image Preview Container for Edit -->
                            <div id="editImagePreviewContainer" class="mt-3 grid grid-cols-3 gap-2 hidden"></div>
                        </div>
                        
                        <div class="flex justify-end space-x-3">
                            <button type="button" onclick="toggleModal('editProjectModal')" class="px-4 py-2 border rounded-lg hover:bg-gray-50 text-black">Cancel</button>
                            <button type="submit" class="px-4 py-2 bg-accent text-white rounded-lg hover:bg-blue-600">Update Project</button>
                        </div>
                    </form>
                </div>
            </div>

            <?php elseif ($admin_section === 'services'): ?>
            <!-- Services Grid (Unchanged from original) -->
            <div class="flex justify-between items-center mb-8">
                <h1 class="text-3xl font-bold text-primary">Manage Services</h1>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php
                $all_services = $db->query("SELECT * FROM services ORDER BY category")->fetchAll();
                foreach ($all_services as $service): ?>
                <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
                    <div class="flex justify-between items-start mb-4">
                        <div class="w-12 h-12 bg-accent rounded-lg flex items-center justify-center">
                            <i class="fas fa-<?php echo $service['icon']; ?> text-white"></i>
                        </div>
                        <div class="space-x-2">
                            <button onclick="editService(<?php echo htmlspecialchars(json_encode($service)); ?>)" class="text-blue-600 hover:text-blue-800">
                                <i class="fas fa-edit text-sm"></i>
                            </button>
                            <form method="POST" onsubmit="return confirm('Are you sure?')" class="inline">
                                <input type="hidden" name="action" value="delete_service">
                                <input type="hidden" name="service_id" value="<?php echo $service['id']; ?>">
                                <button type="submit" class="text-red-600 hover:text-red-800">
                                    <i class="fas fa-trash text-sm"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    <h3 class="text-lg font-semibold mb-2 text-gray-900"><?php echo htmlspecialchars($service['title']); ?></h3>
                    <p class="text-gray-600 text-sm mb-3"><?php echo htmlspecialchars($service['description']); ?></p>
                    <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded text-xs">
                        <?php echo ucfirst(str_replace('_', ' ', $service['category'])); ?>
                    </span>
                </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Edit Service Modal (Same as original) -->
            <div id="editServiceModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
                <div class="bg-white rounded-lg p-6 w-full max-w-md mx-4">
                    <h3 class="text-lg font-semibold mb-4 text-gray-900">Edit Service</h3>
                    <form method="POST">
                        <input type="hidden" name="action" value="edit_service">
                        <input type="hidden" name="service_id" id="edit_service_id">
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-2 text-gray-900">Service Title</label>
                            <input type="text" name="title" id="edit_service_title" required class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-accent bg-white text-black">
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-2 text-gray-900">Description</label>
                            <textarea name="description" id="edit_service_description" rows="3" class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-accent bg-white text-black"></textarea>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-2 text-gray-900">Category</label>
                            <select name="category" id="edit_service_category" required class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-accent bg-white text-black">
                                <option value="Services">Submission Hub</option>
                                <option value="projects">Project Management</option>
                                <option value="land_advisory">Land & Investment Advisory</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-2 text-gray-900">Icon (FontAwesome)</label>
                            <input type="text" name="icon" id="edit_service_icon" required class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-accent bg-white text-black">
                        </div>
                        <div class="flex justify-end space-x-3">
                            <button type="button" onclick="toggleModal('editServiceModal')" class="px-4 py-2 border rounded-lg hover:bg-gray-50 text-black">Cancel</button>
                            <button type="submit" class="px-4 py-2 bg-accent text-white rounded-lg hover:bg-blue-600">Update Service</button>
                        </div>
                    </form>
                </div>
            </div>

           <?php elseif ($admin_section === 'faq'): ?>
            <!-- FAQ Bot Management -->
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-primary">FAQ Bot Management</h1>
                    <p class="text-gray-600">Manage chatbot responses and categories</p>
                </div>
                <button onclick="toggleModal('addFaqModal')" class="bg-accent hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition">
                    <i class="fas fa-plus mr-2"></i>Add New FAQ
                </button>
            </div>

            <!-- FAQ Categories Filter -->
            <div class="mb-6">
                <div class="flex flex-wrap gap-2">
                    <button onclick="filterFAQs('all')" class="px-3 py-1 text-sm rounded-full border border-gray-300 hover:bg-gray-100 faq-filter active">All</button>
                    <button onclick="filterFAQs('services')" class="px-3 py-1 text-sm rounded-full border border-gray-300 hover:bg-gray-100 faq-filter">Services</button>
                    <button onclick="filterFAQs('general')" class="px-3 py-1 text-sm rounded-full border border-gray-300 hover:bg-gray-100 faq-filter">General</button>
                    <button onclick="filterFAQs('coverage')" class="px-3 py-1 text-sm rounded-full border border-gray-300 hover:bg-gray-100 faq-filter">Coverage</button>
                    <button onclick="filterFAQs('pricing')" class="px-3 py-1 text-sm rounded-full border border-gray-300 hover:bg-gray-100 faq-filter">Pricing</button>
                </div>
            </div>

            <!-- FAQ List -->
            <div class="grid gap-4">
                <?php
                $all_faqs = $db->query("SELECT * FROM chatbot_faqs ORDER BY category, created_at DESC")->fetchAll();
                foreach ($all_faqs as $faq): ?>
                <div class="bg-white rounded-lg shadow p-6 faq-item" data-category="<?php echo htmlspecialchars($faq['category']); ?>">
                    <div class="flex justify-between items-start mb-4">
                        <div class="flex-1">
                            <div class="flex items-center mb-2">
                                <h3 class="text-lg font-semibold text-gray-900"><?php echo htmlspecialchars($faq['question']); ?></h3>
                                <span class="ml-3 px-2 py-1 text-xs rounded-full <?php echo $faq['active'] ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                                    <?php echo $faq['active'] ? 'Active' : 'Inactive'; ?>
                                </span>
                                <span class="ml-2 px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">
                                    <?php echo ucfirst($faq['category']); ?>
                                </span>
                            </div>
                            <p class="text-gray-600"><?php echo htmlspecialchars($faq['answer']); ?></p>
                        </div>
                        <div class="flex space-x-2 ml-4">
                            <button onclick="editFaq(<?php echo htmlspecialchars(json_encode($faq)); ?>)" class="text-blue-600 hover:text-blue-800">
                                <i class="fas fa-edit"></i>
                            </button>
                            <form method="POST" onsubmit="return confirm('Are you sure you want to delete this FAQ?')" class="inline">
                                <input type="hidden" name="action" value="delete_faq">
                                <input type="hidden" name="faq_id" value="<?php echo $faq['id']; ?>">
                                <button type="submit" class="text-red-600 hover:text-red-800">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="text-xs text-gray-500">
                        Created: <?php echo date('M d, Y H:i', strtotime($faq['created_at'])); ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Add FAQ Modal -->
            <div id="addFaqModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
                <div class="bg-white rounded-lg p-6 w-full max-w-lg mx-4">
                    <h3 class="text-lg font-semibold mb-4 text-gray-900">Add New FAQ</h3>
                    <form method="POST">
                        <input type="hidden" name="action" value="add_faq">
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-2 text-gray-900">Question</label>
                            <input type="text" name="question" required class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-accent bg-white text-black" placeholder="What question should trigger this response?">
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-2 text-gray-900">Answer</label>
                            <textarea name="answer" rows="4" required class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-accent bg-white text-black" placeholder="The chatbot's response..."></textarea>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-2 text-gray-900">Category</label>
                            <select name="category" required class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-accent bg-white text-black">
                                <option value="">Select Category</option>
                                <option value="services">Services</option>
                                <option value="general">General</option>
                                <option value="coverage">Coverage</option>
                                <option value="pricing">Pricing</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="flex items-center">
                                <input type="checkbox" name="active" checked class="mr-2">
                                <span class="text-sm text-gray-900">Active (chatbot will use this response)</span>
                            </label>
                        </div>
                        <div class="flex justify-end space-x-3">
                            <button type="button" onclick="toggleModal('addFaqModal')" class="px-4 py-2 border rounded-lg hover:bg-gray-50 text-black">Cancel</button>
                            <button type="submit" class="px-4 py-2 bg-accent text-white rounded-lg hover:bg-blue-600">Add FAQ</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Edit FAQ Modal -->
            <div id="editFaqModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
                <div class="bg-white rounded-lg p-6 w-full max-w-lg mx-4">
                    <h3 class="text-lg font-semibold mb-4 text-gray-900">Edit FAQ</h3>
                    <form method="POST">
                        <input type="hidden" name="action" value="edit_faq">
                        <input type="hidden" name="faq_id" id="edit_faq_id">
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-2 text-gray-900">Question</label>
                            <input type="text" name="question" id="edit_faq_question" required class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-accent bg-white text-black">
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-2 text-gray-900">Answer</label>
                            <textarea name="answer" id="edit_faq_answer" rows="4" required class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-accent bg-white text-black"></textarea>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-2 text-gray-900">Category</label>
                            <select name="category" id="edit_faq_category" required class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-accent bg-white text-black">
                                <option value="services">Services</option>
                                <option value="general">General</option>
                                <option value="coverage">Coverage</option>
                                <option value="pricing">Pricing</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="flex items-center">
                                <input type="checkbox" name="active" id="edit_faq_active" class="mr-2">
                                <span class="text-sm text-gray-900">Active (chatbot will use this response)</span>
                            </label>
                        </div>
                        <div class="flex justify-end space-x-3">
                            <button type="button" onclick="toggleModal('editFaqModal')" class="px-4 py-2 border rounded-lg hover:bg-gray-50 text-black">Cancel</button>
                            <button type="submit" class="px-4 py-2 bg-accent text-white rounded-lg hover:bg-blue-600">Update FAQ</button>
                        </div>
                    </form>
                </div>
            </div>
            <?php elseif ($admin_section === 'company'): ?>
<!-- Company Info Management with Image Upload -->
<h1 class="text-3xl font-bold text-primary mb-8">Company Information</h1>

<div class="grid lg:grid-cols-2 gap-8">
    <!-- Left Column - Form -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-6">Update Company Details</h3>
        
        <form method="POST" enctype="multipart/form-data" class="space-y-6">
            <input type="hidden" name="action" value="update_company_info">

            <?php
            $company_fields = [
                'company_name' => 'Company Name',
                'company_description' => 'Company Description', 
                'phone' => 'Phone Number',
                'email' => 'Email Address',
                'address' => 'Address',
                'hero_subtitle' => 'Hero Subtitle',
                'services_subtitle' => 'Services Subtitle',
                'about_paragraph_1' => 'About Section - Paragraph 1',
                'featured_projects_subtitle' => 'Featured Projects Subtitle',
                'cta_title' => 'CTA Title',
                'cta_subtitle' => 'CTA Subtitle'
            ];

            $current_info = $db->query("SELECT field_name, field_value FROM company_info")
                ->fetchAll(PDO::FETCH_KEY_PAIR);

            foreach ($company_fields as $field => $label): ?>
                <div>
                    <label class="block text-sm font-medium mb-2 text-gray-900"><?php echo $label; ?></label>
                    <?php if (in_array($field, ['company_description', 'about_paragraph_1', 'about_paragraph_2', 'cta_subtitle'])): ?>
                        <textarea name="company_info[<?php echo $field; ?>]" rows="3" class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-accent bg-white text-black"><?php echo htmlspecialchars($current_info[$field] ?? ''); ?></textarea>
                    <?php else: ?>
                        <input type="text" 
                               name="company_info[<?php echo $field; ?>]" 
                               value="<?php echo htmlspecialchars($current_info[$field] ?? ''); ?>" 
                               class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-accent bg-white text-black">
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>

            <!-- About Image Upload Section -->
            <div class="border-t pt-6">
                <h4 class="text-md font-semibold text-gray-900 mb-4">About Section Image</h4>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2 text-gray-900">Upload About Image (JPG/PNG only)</label>
                    <input type="file" name="about_image" accept=".jpg,.jpeg,.png" class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-accent bg-white text-black">
                    <p class="text-xs text-gray-500 mt-1">Maximum file size: 5MB. This image will appear in the About section on the homepage.</p>
                </div>

                <!-- Current About Image Preview -->
                <?php if (!empty($current_info['about_image']) && file_exists($current_info['about_image'])): ?>
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2 text-gray-900">Current About Image</label>
                    <div class="relative inline-block">
                        <img src="<?php echo htmlspecialchars($current_info['about_image']); ?>" 
                             alt="Current About Image" 
                             class="w-32 h-24 object-cover rounded-lg border">
                        <!-- <form method="POST" class="inline absolute -top-2 -right-2"> -->
                            <!-- <input type="hidden" name="action" value="delete_about_image"> -->
                            <!-- <button type="button" 
                                    onclick="return confirm('Are you sure you want to delete the about image?')"
                                    class="bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center hover:bg-red-600 transition">
                                <i class="fas fa-times text-xs"></i>
                            </button> -->
                        <!-- </form> -->
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Currently displayed on homepage</p>
                </div>
                <?php endif; ?>
            </div>

            <div class="mt-6 pt-6 border-t">
                <button type="submit" class="bg-accent hover:bg-blue-600 text-white px-6 py-2 rounded-lg transition">
                    <i class="fas fa-save mr-2"></i>Save All Changes
                </button>
            </div>
        </form>
    </div>

    <!-- Right Column - Preview -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-6">Current Website Content Preview</h3>
        
        <!-- About Image Preview -->
        <div class="mb-6">
            <h4 class="font-medium text-gray-700 mb-3">About Section Image</h4>
            <div class="w-full h-48 rounded-lg overflow-hidden border">
                <?php if (!empty($current_info['about_image']) && file_exists($current_info['about_image'])): ?>
                    <img src="<?php echo htmlspecialchars($current_info['about_image']); ?>" 
                         alt="About Preview" 
                         class="w-full h-full object-cover">
                <?php else: ?>
                    <div class="w-full h-full bg-gray-100 flex items-center justify-center">
                        <div class="text-center">
                            <i class="fas fa-camera text-gray-400 text-2xl mb-2"></i>
                            <p class="text-gray-500 text-sm">No about image uploaded</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Content Preview -->
        <div class="space-y-4 text-sm">
            <div>
                <h4 class="font-medium text-gray-700">Contact Information</h4>
                <p><strong>Phone:</strong> <?php echo htmlspecialchars($current_info['phone'] ?? 'Not set'); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($current_info['email'] ?? 'Not set'); ?></p>
                <p><strong>Address:</strong> <?php echo htmlspecialchars($current_info['address'] ?? 'Not set'); ?></p>
            </div>
            
            <div>
                <h4 class="font-medium text-gray-700">Homepage Content</h4>
                <p><strong>Hero Title:</strong> <?php echo htmlspecialchars($current_info['company_description'] ?? 'Not set'); ?></p>
                <p><strong>Hero Subtitle:</strong> <?php echo htmlspecialchars($current_info['hero_subtitle'] ?? 'Not set'); ?></p>
            </div>
            
            <div>
                <h4 class="font-medium text-gray-700">About Section</h4>
                <p><strong>Paragraph 1:</strong> <?php echo htmlspecialchars(substr($current_info['about_paragraph_1'] ?? 'Not set', 0, 100)); ?><?php echo strlen($current_info['about_paragraph_1'] ?? '') > 100 ? '...' : ''; ?></p>
                <p><strong>Paragraph 2:</strong> <?php echo htmlspecialchars(substr($current_info['about_paragraph_2'] ?? 'Not set', 0, 100)); ?><?php echo strlen($current_info['about_paragraph_2'] ?? '') > 100 ? '...' : ''; ?></p>
            </div>
        </div>
    </div>
</div>

<?php
// Add blog section in the main content area (after company section, around line 1200):
elseif ($admin_section === 'blog'): ?>
<!-- Blog Management Section -->
<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-3xl font-bold text-primary">Blog Management</h1>
        <p class="text-gray-600">Create and manage blog posts and insights</p>
    </div>
    <button onclick="toggleModal('addBlogModal')" class="bg-accent hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition">
        <i class="fas fa-plus mr-2"></i>New Blog Post
    </button>
</div>

<!-- Blog Stats -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white p-6 rounded-lg shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-secondary">Total Posts</p>
                <p class="text-3xl font-bold text-primary"><?php echo $total_blog_posts; ?></p>
            </div>
            <i class="fas fa-file-alt text-blue-500 text-2xl"></i>
        </div>
    </div>
    <div class="bg-white p-6 rounded-lg shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-secondary">Published</p>
                <p class="text-3xl font-bold text-primary"><?php echo $published_posts; ?></p>
            </div>
            <i class="fas fa-check-circle text-green-500 text-2xl"></i>
        </div>
    </div>
    <div class="bg-white p-6 rounded-lg shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-secondary">Drafts</p>
                <p class="text-3xl font-bold text-primary"><?php echo $total_blog_posts - $published_posts; ?></p>
            </div>
            <i class="fas fa-edit text-gray-500 text-2xl"></i>
        </div>
    </div>
    <div class="bg-white p-6 rounded-lg shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-secondary">Pending Comments</p>
                <p class="text-3xl font-bold text-primary"><?php echo $pending_comments; ?></p>
            </div>
            <i class="fas fa-comments text-yellow-500 text-2xl"></i>
        </div>
    </div>
</div>

<!-- Tabs for Posts and Comments -->
<div class="bg-white rounded-lg shadow">
    <div class="border-b">
        <nav class="flex">
            <button onclick="showBlogTab('posts')" class="blog-tab-btn px-6 py-3 text-sm font-medium border-b-2 border-accent text-accent" data-tab="posts">
                <i class="fas fa-file-alt mr-2"></i>Blog Posts
            </button>
            <button onclick="showBlogTab('comments')" class="blog-tab-btn px-6 py-3 text-sm font-medium text-gray-600 hover:text-gray-800" data-tab="comments">
                <i class="fas fa-comments mr-2"></i>Comments
                <?php if ($pending_comments > 0): ?>
                    <span class="ml-2 bg-yellow-500 text-white text-xs px-2 py-0.5 rounded-full"><?php echo $pending_comments; ?></span>
                <?php endif; ?>
            </button>
            <button onclick="showBlogTab('categories')" class="blog-tab-btn px-6 py-3 text-sm font-medium text-gray-600 hover:text-gray-800" data-tab="categories">
                <i class="fas fa-folder mr-2"></i>Categories
            </button>
        </nav>
    </div>

    <!-- Blog Posts Tab -->
    <div id="blog-posts-tab" class="blog-tab-content p-6">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Title</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Views</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php
                    $blog_posts = $db->query("SELECT * FROM blog_posts ORDER BY created_at DESC")->fetchAll();
                    foreach ($blog_posts as $post): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <?php if ($post['featured_image']): ?>
                                <img src="<?php echo htmlspecialchars($post['featured_image']); ?>" class="w-10 h-10 rounded object-cover mr-3">
                                <?php endif; ?>
                                <div>
                                    <p class="font-semibold text-gray-900"><?php echo htmlspecialchars($post['title']); ?></p>
                                    <?php if ($post['featured']): ?>
                                    <span class="text-xs bg-purple-100 text-purple-800 px-2 py-0.5 rounded">Featured</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            <?php echo htmlspecialchars($post['category'] ?? 'Uncategorized'); ?>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded-full <?php echo $post['published'] ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'; ?>">
                                <?php echo $post['published'] ? 'Published' : 'Draft'; ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            <?php echo number_format($post['views']); ?>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            <?php echo date('M d, Y', strtotime($post['created_at'])); ?>
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <button onclick="editBlogPost(<?php echo htmlspecialchars(json_encode($post)); ?>)" class="text-blue-600 hover:text-blue-800 mr-3">
                                <i class="fas fa-edit"></i>
                            </button>
                            <a href="?page=blog&post=<?php echo $post['slug']; ?>" target="_blank" class="text-green-600 hover:text-green-800 mr-3">
                                <i class="fas fa-eye"></i>
                            </a>
                            <form method="POST" onsubmit="return confirm('Delete this blog post?')" class="inline">
                                <input type="hidden" name="action" value="delete_blog_post">
                                <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
                                <button type="submit" class="text-red-600 hover:text-red-800">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Comments Tab -->
    <div id="blog-comments-tab" class="blog-tab-content hidden p-6">
        <div class="space-y-4">
            <?php
            $comments = $db->query("
                SELECT c.*, p.title as post_title 
                FROM blog_comments c 
                JOIN blog_posts p ON c.post_id = p.id 
                ORDER BY c.created_at DESC
            ")->fetchAll();
            
            foreach ($comments as $comment): ?>
            <div class="border rounded-lg p-4 <?php echo !$comment['approved'] ? 'bg-yellow-50' : 'bg-white'; ?>">
                <div class="flex justify-between items-start">
                    <div class="flex-1">
                        <div class="flex items-center mb-2">
                            <span class="font-semibold text-gray-900"><?php echo htmlspecialchars($comment['commenter_name']); ?></span>
                            <span class="mx-2 text-gray-400">•</span>
                            <span class="text-sm text-gray-600"><?php echo htmlspecialchars($comment['commenter_email'] ?? 'No email'); ?></span>
                            <span class="mx-2 text-gray-400">•</span>
                            <span class="text-sm text-gray-600"><?php echo date('M d, Y H:i', strtotime($comment['created_at'])); ?></span>
                        </div>
                        <p class="text-gray-700 mb-2"><?php echo htmlspecialchars($comment['comment']); ?></p>
                        <p class="text-sm text-gray-500">
                            On post: <a href="?page=blog&post=<?php echo $comment['post_id']; ?>" class="text-blue-600 hover:underline">
                                <?php echo htmlspecialchars($comment['post_title']); ?>
                            </a>
                        </p>
                    </div>
                    <div class="flex space-x-2 ml-4">
                        <form method="POST" class="inline">
                            <input type="hidden" name="action" value="moderate_comment">
                            <input type="hidden" name="comment_id" value="<?php echo $comment['id']; ?>">
                            <input type="hidden" name="approved" value="<?php echo $comment['approved'] ? '0' : '1'; ?>">
                            <button type="submit" class="px-3 py-1 text-sm rounded <?php echo $comment['approved'] ? 'bg-gray-200 hover:bg-gray-300' : 'bg-green-500 text-white hover:bg-green-600'; ?>">
                                <?php echo $comment['approved'] ? 'Unapprove' : 'Approve'; ?>
                            </button>
                        </form>
                        <form method="POST" onsubmit="return confirm('Delete this comment?')" class="inline">
                            <input type="hidden" name="action" value="delete_comment">
                            <input type="hidden" name="comment_id" value="<?php echo $comment['id']; ?>">
                            <button type="submit" class="text-red-600 hover:text-red-800">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Categories Tab -->
    <div id="blog-categories-tab" class="blog-tab-content hidden p-6">
        <div class="mb-4">
            <form method="POST" class="flex gap-2">
                <input type="hidden" name="action" value="add_blog_category">
                <input type="text" name="name" placeholder="Category name" required class="border rounded px-3 py-2 bg-white text-black">
                <input type="text" name="description" placeholder="Description" class="border rounded px-3 py-2 flex-1 bg-white text-black">
                <button type="submit" class="bg-accent text-white px-4 py-2 rounded hover:bg-blue-600">Add Category</button>
            </form>
        </div>
        <div class="grid md:grid-cols-2 gap-4">
            <?php
            $categories = $db->query("SELECT * FROM blog_categories ORDER BY name")->fetchAll();
            foreach ($categories as $category): ?>
            <div class="border rounded-lg p-4">
                <h4 class="font-semibold text-gray-900"><?php echo htmlspecialchars($category['name']); ?></h4>
                <p class="text-sm text-gray-600"><?php echo htmlspecialchars($category['description'] ?? ''); ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Add/Edit Blog Post Modal -->
<div id="addBlogModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 w-full max-w-4xl mx-4 max-h-[90vh] overflow-y-auto">
        <h3 class="text-lg font-semibold mb-4 text-gray-900">Create New Blog Post</h3>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="action" value="add_blog_post">
            <input type="hidden" name="post_id" id="edit_post_id">
            <input type="hidden" name="existing_featured_image" id="edit_existing_featured_image">
            
            <div class="grid md:grid-cols-2 gap-4">
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2 text-gray-900">Title *</label>
                    <input type="text" name="title" id="blog_title" required class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-accent bg-white text-black">
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2 text-gray-900">Category</label>
                    <select name="category" id="blog_category" class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-accent bg-white text-black">
                        <option value="">Select Category</option>
                        <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo htmlspecialchars($cat['name']); ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <div class="mb-4">
                <label class="block text-sm font-medium mb-2 text-gray-900">Excerpt (Brief description)</label>
                <textarea name="excerpt" id="blog_excerpt" rows="2" class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-accent bg-white text-black"></textarea>
            </div>
            
            <div class="mb-4">
                <label class="block text-sm font-medium mb-2 text-gray-900">Content *</label>
                <textarea name="content" id="blog_content" rows="10" required class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-accent bg-white text-black"></textarea>
                <p class="text-xs text-gray-500 mt-1">You can use basic HTML for formatting</p>
            </div>
            
            <div class="grid md:grid-cols-2 gap-4">
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2 text-gray-900">Tags (comma separated)</label>
                    <input type="text" name="tags" id="blog_tags" placeholder="construction, development, insights" class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-accent bg-white text-black">
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2 text-gray-900">Featured Image</label>
                    <input type="file" name="featured_image" accept=".jpg,.jpeg,.png" class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-accent bg-white text-black">
                </div>
            </div>
            
            <div class="flex items-center space-x-6 mb-4">
                <label class="flex items-center">
                    <input type="checkbox" name="published" id="blog_published" class="mr-2">
                    <span class="text-sm text-gray-900">Publish immediately</span>
                </label>
                <label class="flex items-center">
                    <input type="checkbox" name="featured" id="blog_featured" class="mr-2">
                    <span class="text-sm text-gray-900">Featured post</span>
                </label>
            </div>
            
            <div class="flex justify-end space-x-3">
                <button type="button" onclick="toggleModal('addBlogModal')" class="px-4 py-2 border rounded-lg hover:bg-gray-50 text-black">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-accent text-white rounded-lg hover:bg-blue-600">Save Post</button>
            </div>
        </form>
    </div>
</div>

<script>
// Blog management functions
function showBlogTab(tab) {
    // Hide all tabs
    document.querySelectorAll('.blog-tab-content').forEach(content => {
        content.classList.add('hidden');
    });
    
    // Remove active class from all buttons
    document.querySelectorAll('.blog-tab-btn').forEach(btn => {
        btn.classList.remove('border-b-2', 'border-accent', 'text-accent');
        btn.classList.add('text-gray-600');
    });
    
    // Show selected tab
    document.getElementById(`blog-${tab}-tab`).classList.remove('hidden');
    
    // Add active class to selected button
    const activeBtn = document.querySelector(`.blog-tab-btn[data-tab="${tab}"]`);
    activeBtn.classList.add('border-b-2', 'border-accent', 'text-accent');
    activeBtn.classList.remove('text-gray-600');
}

function editBlogPost(post) {
    document.getElementById('edit_post_id').value = post.id;
    document.getElementById('blog_title').value = post.title;
    document.getElementById('blog_excerpt').value = post.excerpt || '';
    document.getElementById('blog_content').value = post.content;
    document.getElementById('blog_category').value = post.category || '';
    document.getElementById('blog_tags').value = post.tags || '';
    document.getElementById('blog_published').checked = post.published == 1;
    document.getElementById('blog_featured').checked = post.featured == 1;
    document.getElementById('edit_existing_featured_image').value = post.featured_image || '';
    
    // Change form action for editing
    document.querySelector('#addBlogModal form input[name="action"]').value = 'edit_blog_post';
    document.querySelector('#addBlogModal h3').textContent = 'Edit Blog Post';
    
    toggleModal('addBlogModal');
}

// Reset form when opening for new post
document.addEventListener('DOMContentLoaded', function() {
    const addBlogBtn = document.querySelector('button[onclick*="addBlogModal"]');
    if (addBlogBtn) {
        addBlogBtn.addEventListener('click', function() {
            document.querySelector('#addBlogModal form').reset();
            document.querySelector('#addBlogModal form input[name="action"]').value = 'add_blog_post';
            document.querySelector('#addBlogModal h3').textContent = 'Create New Blog Post';
            document.getElementById('edit_post_id').value = '';
        });
    }
});
</script>
            
            <?php else: ?>
            <!-- Default/Other sections -->
            <h1 class="text-3xl font-bold text-primary mb-8">Admin Section: <?php echo ucfirst($admin_section); ?></h1>
            <div class="bg-white rounded-lg shadow p-6">
                <p class="text-gray-600">This section is under development.</p>
                <p class="text-sm text-gray-500 mt-2">More features will be added here soon.</p>
            </div>
            <?php endif; ?>

        </div>
    </div>
</div>


<style>
    .faq-filter.active {
        background-color: #3b82f6;
        color: white;
        border-color: #3b82f6;
    }
    
    .slider-image {
        transition: opacity 0.3s ease-in-out;
    }

    .slider-nav {
        transition: all 0.2s ease;
    }

    .slider-nav:hover {
        transform: translateY(-50%) scale(1.1);
    }
</style>

<script>
function toggleModal(modalId) {
    const modal = document.getElementById(modalId);
    modal.classList.toggle('hidden');
}

// UPDATED: Project management functions with multiple images
function editProject(project) {
    document.getElementById('edit_project_id').value = project.id;
    document.getElementById('edit_title').value = project.title;
    document.getElementById('edit_category').value = project.category;
    document.getElementById('edit_status').value = project.status;
    document.getElementById('edit_existing_image').value = project.image_url || '';
    
    const parts = project.description.split(' - ');
    if (parts.length > 0) {
        document.getElementById('edit_state').value = parts[0];
        document.getElementById('edit_description').value = parts.slice(1).join(' - ');
    } else {
        document.getElementById('edit_description').value = project.description;
    }
    
    // Clear preview
    document.getElementById('editImagePreviewContainer').innerHTML = '';
    document.getElementById('editImagePreviewContainer').classList.add('hidden');
    
    toggleModal('editProjectModal');
}

// NEW: Image slider functionality
let sliderIndices = {};

function navigateSlider(projectId, direction) {
    const slider = document.getElementById('slider-' + projectId);
    const images = slider.querySelectorAll('.slider-image');
    
    if (!sliderIndices[projectId]) {
        sliderIndices[projectId] = 0;
    }
    
    // Hide current image
    images[sliderIndices[projectId]].classList.remove('opacity-100');
    images[sliderIndices[projectId]].classList.add('opacity-0');
    
    // Calculate new index
    sliderIndices[projectId] += direction;
    if (sliderIndices[projectId] < 0) {
        sliderIndices[projectId] = images.length - 1;
    } else if (sliderIndices[projectId] >= images.length) {
        sliderIndices[projectId] = 0;
    }
    
    // Show new image
    images[sliderIndices[projectId]].classList.remove('opacity-0');
    images[sliderIndices[projectId]].classList.add('opacity-100');
    
    event.stopPropagation();
}

// NEW: Preview multiple images before upload
function previewMultipleImages(input, mode = 'add') {
    const containerId = mode === 'edit' ? 'editImagePreviewContainer' : 'imagePreviewContainer';
    const container = document.getElementById(containerId);
    container.innerHTML = '';
    
    if (input.files && input.files.length > 0) {
        container.classList.remove('hidden');
        
        Array.from(input.files).forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const div = document.createElement('div');
                div.className = 'relative';
                div.innerHTML = `
                    <img src="${e.target.result}" class="w-full h-20 object-cover rounded border">
                    <div class="absolute top-1 right-1 bg-black bg-opacity-50 text-white text-xs px-1 rounded">
                        ${index + 1}
                    </div>
                `;
                container.appendChild(div);
            };
            reader.readAsDataURL(file);
        });
    } else {
        container.classList.add('hidden');
    }
}

// Service management functions (Unchanged)
function editService(service) {
    document.getElementById('edit_service_id').value = service.id;
    document.getElementById('edit_service_title').value = service.title;
    document.getElementById('edit_service_description').value = service.description;
    document.getElementById('edit_service_category').value = service.category;
    document.getElementById('edit_service_icon').value = service.icon;
    toggleModal('editServiceModal');
}

// FAQ management functions (Unchanged)
function editFaq(faq) {
    document.getElementById('edit_faq_id').value = faq.id;
    document.getElementById('edit_faq_question').value = faq.question;
    document.getElementById('edit_faq_answer').value = faq.answer;
    document.getElementById('edit_faq_category').value = faq.category;
    document.getElementById('edit_faq_active').checked = faq.active == 1;
    toggleModal('editFaqModal');
}

function filterFAQs(category) {
    const faqItems = document.querySelectorAll('.faq-item');
    const filterButtons = document.querySelectorAll('.faq-filter');
    
    filterButtons.forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');
    
    faqItems.forEach(item => {
        if (category === 'all' || item.dataset.category === category) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}

// Blog management functions
function showBlogTab(tab) {
    document.querySelectorAll('.blog-tab-content').forEach(content => {
        content.classList.add('hidden');
    });
    
    document.querySelectorAll('.blog-tab-btn').forEach(btn => {
        btn.classList.remove('border-b-2', 'border-accent', 'text-accent');
        btn.classList.add('text-gray-600');
    });
    
    document.getElementById(`blog-${tab}-tab`).classList.remove('hidden');
    
    const activeBtn = document.querySelector(`.blog-tab-btn[data-tab="${tab}"]`);
    activeBtn.classList.add('border-b-2', 'border-accent', 'text-accent');
    activeBtn.classList.remove('text-gray-600');
}

function editBlogPost(post) {
    document.getElementById('edit_post_id').value = post.id;
    document.getElementById('blog_title').value = post.title;
    document.getElementById('blog_excerpt').value = post.excerpt || '';
    document.getElementById('blog_content').value = post.content;
    document.getElementById('blog_category').value = post.category || '';
    document.getElementById('blog_tags').value = post.tags || '';
    document.getElementById('blog_published').checked = post.published == 1;
    document.getElementById('blog_featured').checked = post.featured == 1;
    document.getElementById('edit_existing_featured_image').value = post.featured_image || '';
    
    document.querySelector('#addBlogModal form input[name="action"]').value = 'edit_blog_post';
    document.querySelector('#addBlogModal h3').textContent = 'Edit Blog Post';
    
    toggleModal('addBlogModal');
}

// Form validation and event handlers
document.addEventListener('DOMContentLoaded', function() {
    // File upload validation
    const fileInputs = document.querySelectorAll('input[type="file"]');
    fileInputs.forEach(input => {
        input.addEventListener('change', function(e) {
            const files = e.target.files;
            if (!files.length) return;
            
            const maxSize = 5 * 1024 * 1024; // 5MB
            const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];
            
            for (let i = 0; i < files.length; i++) {
                const file = files[i];
                
                if (!allowedTypes.includes(file.type)) {
                    alert('Please select only JPG or PNG files.');
                    e.target.value = '';
                    return;
                }
                
                if (file.size > maxSize) {
                    alert('File size must be less than 5MB: ' + file.name);
                    e.target.value = '';
                    return;
                }
            }
            
            console.log(files.length + ' file(s) selected');
        });
    });
    
    // Close modals when clicking outside
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('fixed') && e.target.classList.contains('inset-0')) {
            const modals = document.querySelectorAll('.fixed.inset-0:not(.hidden)');
            modals.forEach(modal => {
                if (modal.contains(e.target) && e.target === modal) {
                    modal.classList.add('hidden');
                }
            });
        }
    });
    
    // Escape key to close modals
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const modals = document.querySelectorAll('.fixed.inset-0:not(.hidden)');
            modals.forEach(modal => modal.classList.add('hidden'));
        }
    });
    
    // Blog form reset
    const addBlogBtn = document.querySelector('button[onclick*="addBlogModal"]');
    if (addBlogBtn) {
        addBlogBtn.addEventListener('click', function() {
            const form = document.querySelector('#addBlogModal form');
            if (form) {
                form.reset();
                form.querySelector('input[name="action"]').value = 'add_blog_post';
                document.querySelector('#addBlogModal h3').textContent = 'Create New Blog Post';
                document.getElementById('edit_post_id').value = '';
            }
        });
    }
});

// Success/Error message auto-hide
setTimeout(() => {
    const successMessage = document.querySelector('.bg-green-100');
    const errorMessage = document.querySelector('.bg-red-100');
    
    if (successMessage) {
        successMessage.style.transition = 'opacity 0.5s';
        successMessage.style.opacity = '0';
        setTimeout(() => {
            if (successMessage.parentNode) {
                successMessage.remove();
            }
        }, 500);
    }
    
    if (errorMessage) {
        errorMessage.style.transition = 'opacity 0.5s';
        errorMessage.style.opacity = '0';
        setTimeout(() => {
            if (errorMessage.parentNode) {
                errorMessage.remove();
            }
        }, 500);
    }
}, 5000);

// Dashboard stats animation
function animateCounters() {
    const counters = document.querySelectorAll('.text-3xl.font-bold');
    counters.forEach(counter => {
        const target = parseInt(counter.textContent);
        if (!isNaN(target) && target > 0) {
            let current = 0;
            const increment = target / 20;
            
            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    counter.textContent = target;
                    clearInterval(timer);
                } else {
                    counter.textContent = Math.floor(current);
                }
            }, 50);
        }
    });
}

// Initialize dashboard features
if (window.location.search.includes('section=dashboard') || !window.location.search.includes('section=')) {
    setTimeout(animateCounters, 500);
}

// Image drag and drop functionality
function initImageUpload() {
    const fileInputs = document.querySelectorAll('input[type="file"]');
    
    fileInputs.forEach(input => {
        const container = input.parentElement;
        
        container.addEventListener('dragover', function(e) {
            e.preventDefault();
            container.classList.add('border-accent', 'bg-blue-50');
        });
        
        container.addEventListener('dragleave', function(e) {
            e.preventDefault();
            container.classList.remove('border-accent', 'bg-blue-50');
        });
        
        container.addEventListener('drop', function(e) {
            e.preventDefault();
            container.classList.remove('border-accent', 'bg-blue-50');
            
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                input.files = files;
                input.dispatchEvent(new Event('change'));
            }
        });
    });
}

// Initialize enhanced features
document.addEventListener('DOMContentLoaded', function() {
    initImageUpload();
});

console.log('Zenith Admin Dashboard with Multiple Image Upload loaded successfully');
</script>