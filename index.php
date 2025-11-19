<?php
session_start();
require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

// Handle login
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    $stmt = $db->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header('Location: ?page=admin');
        exit;
    } else {
        $login_error = "Invalid credentials";
    }
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: ?page=home');
    exit;
}

// Handle inquiry submission
if (isset($_POST['submit_inquiry'])) {
    try {
        $stmt = $db->prepare("INSERT INTO inquiries (name, email, phone, project_type, location, message) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $_POST['name'],
            $_POST['email'],
            $_POST['phone'] ?? null,
            $_POST['project_type'],
            $_POST['location'] ?? null,
            $_POST['message'] ?? null
        ]);
        $inquiry_success = "Thank you! Your inquiry has been submitted successfully. We'll get back to you within 24 hours.";
    } catch (Exception $e) {
        $inquiry_error = "Sorry, there was an error submitting your inquiry. Please try again.";
    }
}

$page = $_GET['page'] ?? 'home';
?>
<?php
$stmt = $db->query("SELECT field_name, field_value FROM company_info");
$current_info = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php 
        $titles = [
            'home' => 'Zenith Property Consultancy - From Land to Station',
            'services' => 'Our Services - Zenith Property Consultancy',
            'projects' => 'Our Projects - Zenith Property Consultancy', 
            'contact' => 'Contact Us - Zenith Property Consultancy',
            'about' =>'About Us - Zenith Property Consultancy',
            'blog' => 'Blog & Insights - Zenith Property Consultancy',
            'login' => 'Admin Login - Zenith Property Consultancy',
            'admin' => 'Admin Dashboard - Zenith Property Consultancy'
        ];
        echo $titles[$page] ?? 'Zenith Property Consultancy';
    ?></title>
    <meta name="description" content="Professional property development consultancy services in Kuala Lumpur. From land acquisition to regulatory approvals, we streamline your development process.">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   <script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    primary: '#134686',
                    secondary: '#1e293b',
                    accent: '#003161',
                    royalYellow: '#FFD700'
                }
            }
        }
    }
</script>

</head>
<body class="bg-gray-50">

<?php if ($page !== 'login'): ?>
<nav class="bg-primary text-white shadow-lg sticky top-0 z-40">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between items-center h-16">
            <div class="flex items-center">
                <a href="?page=home" class="text-xl font-bold hover:text-accent transition">
                <img src="image/zenith_logo.png" alt="Zenith Logo" class="w-12 h-auto">
                </a>
                <span class="ml-2 text-sm text-gray-300 hidden md:inline">Zenith Property Consultancy</span>
            </div>
            <div class="hidden md:flex space-x-8">
                <a href="?page=home" 
                class="hover:text-royalYellow transition <?php echo $page === 'home' ? 'text-royalYellow' : ''; ?>">Home</a>
                <div class="relative group">
                   <button class="hover:text-royalYellow transition <?php echo in_array($page, ['services', 'submission-hub', 'project-management', 'land-advisory']) ? 'text-royalYellow' : ''; ?> flex items-center">
                        Services
                        <i class="fas fa-chevron-down ml-1 text-sm group-hover:rotate-180 transition-transform duration-200"></i>
                    </button>
                    
                    <div class="absolute top-full left-0 mt-2 w-72 bg-white rounded-lg shadow-xl border opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 transform group-hover:translate-y-0 translate-y-2">
                        <div class="py-2">
                            <a href="?page=services" class="block px-4 py-3 text-gray-800 hover:bg-accent hover:text-white transition-colors duration-200">
                                <div class="flex items-start">
                                    <i class="fas fa-file-alt text-accent group-hover:text-white mt-1 mr-3"></i>
                                    <div>
                                        <h4 class="font-semibold">Submission Hub</h4>
                                        <p class="text-sm opacity-75">Regulatory submissions & approvals</p>
                                    </div>
                                </div>
                            </a>
                            <a href="?page=project-management" class="block px-4 py-3 text-gray-800 hover:bg-accent hover:text-white transition-colors duration-200">
                                <div class="flex items-start">
                                    <i class="fas fa-clipboard-list text-accent group-hover:text-white mt-1 mr-3"></i>
                                    <div>
                                        <h4 class="font-semibold">Project Management Consultancy</h4>
                                        <p class="text-sm opacity-75">End-to-end project guidance</p>
                                    </div>
                                </div>
                            </a>
                            <a href="?page=land-advisory" class="block px-4 py-3 text-gray-800 hover:bg-accent hover:text-white transition-colors duration-200">
                                <div class="flex items-start">
                                    <i class="fas fa-map-marked-alt text-accent group-hover:text-white mt-1 mr-3"></i>
                                    <div>
                                        <h4 class="font-semibold">Land & Investment Advisory</h4>
                                        <p class="text-sm opacity-75">Investment feasibility & advisory</p>
                                    </div>
                                </div>
                            </a>
                            <div class="border-t mt-2 pt-2">
                                <a>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
               <a href="?page=blog" class="hover:text-royalYellow transition <?php echo $page === 'blog' ? 'text-royalYellow' : ''; ?>">Blog</a>
               <a href="?page=about-us" class="hover:text-royalYellow transition <?php echo $page === 'about_us' ? 'text-royalYellow' : ''; ?>">About Us</a>
                <a href="?page=contact" class="hover:text-royalYellow transition <?php echo $page === 'contact' ? 'text-royalYellow' : ''; ?>">Contact</a>
               <?php if (isset($_SESSION['admin_logged_in'])): ?>
                <a href="?page=admin" class="hover:text-accent transition <?php echo $page === 'admin' ? 'text-accent' : ''; ?>">Dashboard</a>
                <a href="?logout=1" class="hover:text-red-400 transition">Logout</a>
                <?php endif; ?>
            </div>
            <div class="md:hidden">
                <button id="mobile-menu-btn" class="text-white hover:text-accent transition">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </div>
    
    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden md:hidden bg-primary border-t border-gray-600">
        <a href="?page=home" class="block px-4 py-3 hover:bg-gray-700 <?php echo $page === 'home' ? 'bg-gray-700' : ''; ?>">Home</a>
        
        <div class="border-t border-gray-600">
            <div class="px-4 py-2 text-gray-300 text-sm font-semibold">Services</div>
            <a href="?page=services" class="block px-6 py-2 hover:bg-gray-700 text-sm">
                <i class="fas fa-file-alt mr-2"></i>Submission Hub
            </a>
            <a href="?page=project-management" class="block px-6 py-2 hover:bg-gray-700 text-sm">
                <i class="fas fa-clipboard-list mr-2"></i>Project Management
            </a>
            <a href="?page=land-advisory" class="block px-6 py-2 hover:bg-gray-700 text-sm">
                <i class="fas fa-map-marked-alt mr-2"></i>Land Advisory
            </a>
        </div>
        
        <a href="?page=projects" class="block px-4 py-3 hover:bg-gray-700 <?php echo $page === 'projects' ? 'bg-gray-700' : ''; ?>">Projects</a>
        <a href="?page=blog" class="block px-4 py-3 hover:bg-gray-700 <?php echo $page === 'blog' ? 'bg-gray-700' : ''; ?>">Blog</a>
        <a href="?page=contact" class="block px-4 py-3 hover:bg-gray-700 <?php echo $page === 'contact' ? 'bg-gray-700' : ''; ?>">Contact</a>
       <?php if (isset($_SESSION['admin_logged_in'])): ?>
        <a href="?page=admin" class="block px-4 py-3 hover:bg-gray-700">Dashboard</a>
        <a href="?logout=1" class="block px-4 py-3 hover:bg-gray-700">Logout</a>
        <?php endif; ?>
    </div>
</nav>
<?php endif; ?>

<?php
switch ($page) {
    case 'home':
        include 'pages/home.php';
        break;
    case 'services':
        include 'pages/services.php';
        break;
    case 'project-management':
        include 'pages/projects.php';
        break;
    case 'land-advisory':
        include 'pages/land.php';
        break;
    case 'blog':
        include 'pages/blog.php';
        break;
    case 'contact':
        include 'pages/contact.php';
        break;
    case 'about-us':
        include 'pages/about_us.php';
        break;
    case 'login':
        include 'pages/login.php';
        break;
    case 'admin':
        if (!isset($_SESSION['admin_logged_in'])) {
            header('Location: ?page=login');
            exit;
        }
        include 'pages/admin/dashboard.php';
        break;
    default:
        include 'pages/home.php';
}
?>

<?php if ($page !== 'login' && $page !== 'admin'): ?>
    
<footer class="bg-primary text-white py-12">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid md:grid-cols-4 gap-8 mb-8">
            <div>
                <h3 class="text-xl font-bold mb-4">ZENITH</h3>
                <p class="text-gray-300 mb-4">Professional property development consultancy services in Kuala Lumpur.</p>
                <!-- <div class="flex space-x-4">
                    <a href="#" class="text-gray-300 hover:text-accent transition"><i class="fab fa-facebook"></i></a>
                    <a href="#" class="text-gray-300 hover:text-accent transition"><i class="fab fa-linkedin"></i></a>
                    <a href="#" class="text-gray-300 hover:text-accent transition"><i class="fab fa-instagram"></i></a>
                </div> -->
            </div>
            
            <div>
                <h4 class="font-semibold mb-4">Services</h4>
                <ul class="space-y-2 text-gray-300">
                    <li><a href="?page=services" class="hover:text-accent transition">Submission Hub</a></li>
                    <li><a href="?page=project-management" class="hover:text-accent transition">Project Management</a></li>
                    <li><a href="?page=land-advisory" class="hover:text-accent transition">Land Advisory</a></li>
                </ul>
            </div>
            
            <div>
                <h4 class="font-semibold mb-4">Company</h4>
                <ul class="space-y-2 text-gray-300">
                    <li><a href="?page=about-us" class="hover:text-accent transition">About Us</a></li>
                    <li><a href="?page=blog" class="hover:text-accent transition">Blog</a></li>
                    <li><a href="?page=contact" class="hover:text-accent transition">Contact</a></li>
                </ul>
            </div>
            
            <div>
                <h4 class="font-semibold mb-4">Contact Info</h4>
                <div class="text-gray-300 space-y-3">
                    <p class="flex items-start">
                        <i class="fas fa-phone mr-3 mt-1"></i>
                        <span><?php echo htmlspecialchars($current_info['phone'] ?? '+601 04320039'); ?></span>
                    </p>
                    <p class="flex items-start">
                        <i class="fas fa-envelope mr-3 mt-1"></i>
                        <span><?php echo htmlspecialchars($current_info['email'] ?? 'borhan.zenith@gmail.com'); ?></span>
                    </p>
                    <p class="flex items-start">
                        <i class="fas fa-map-marker-alt mr-3 mt-1"></i>
                        <span><?php echo htmlspecialchars($current_info['address'] ?? 'D-01-01 Menara Mitraland, No. 13A, Jalan PJU 5/1, Kota Damansara, 47810 Petaling Jaya, Selangor, Malaysia'); ?></span>
                    </p>
                </div>
            </div>
        </div>
        
        <div class="border-t border-b border-gray-600 py-8 my-8">
            <div class="text-center mb-6">
                <p class="text-sm text-gray-400 uppercase tracking-wider">Panel of Consultants</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Consultant 1 -->
                <div class="text-center">
                    <div class="w-full flex justify-center mb-4">
                        <img src="image/panel_consultants_1.png" 
                             alt="DZA Consult SDN BHD" 
                             class="panel-consultants-img max-w-full h-auto"
                             style="mix-blend-mode: screen; opacity: 0.9; max-height: 120px; object-fit: contain;">
                    </div>
                    <div class="text-xs text-gray-400 leading-relaxed">
                        <p class="font-semibold text-gray-300 mb-1">DZA Consult SDN BHD</p>
                        <p>No.8b, Jalan SS3/33, 47300</p>
                        <p>Petaling Jaya, Selangor</p>
                    </div>
                </div>
                
                <!-- Consultant 2 -->
                <div class="text-center">
                    <div class="w-full flex justify-center mb-4">
                        <img src="image/panel_consultants_2.png" 
                             alt="CITIPLAN Design Works SDN BHD" 
                             class="panel-consultants-img max-w-full h-auto"
                             style="mix-blend-mode: screen; opacity: 0.9; max-height: 120px; object-fit: contain;">
                    </div>
                    <div class="text-xs text-gray-400 leading-relaxed">
                        <p class="font-semibold text-gray-300 mb-1">CITIPLAN Design Works SDN BHD</p>
                        <p>16-1, Jalan Opera D U2/D</p>
                        <p>Taman TTDI Jaya, 40150</p>
                        <p>Shah Alam, Selangor</p>
                    </div>
                </div>
                
                <!-- Consultant 3 -->
                <div class="text-center">
                    <div class="w-full flex justify-center mb-4">
                        <img src="image/panel_consultants_3.png" 
                             alt="Perunding Nuklues SDN BHD" 
                             class="panel-consultants-img max-w-full h-auto"
                             style="mix-blend-mode: screen; opacity: 0.9; max-height: 120px; object-fit: contain;">
                    </div>
                    <div class="text-xs text-gray-400 leading-relaxed">
                        <p class="font-semibold text-gray-300 mb-1">Perunding Nuklues SDN BHD</p>
                        <p>No.13-2B, Jalan 2/4C</p>
                        <p>Desa Melawati 53100</p>
                        <p>Kuala Lumpur</p>
                    </div>
                </div>
                
                <!-- Consultant 4 -->
                <div class="text-center">
                    <div class="w-full flex justify-center mb-4">
                        <img src="image/panel_consultants_4.png" 
                             alt="The Strand Consultant" 
                             class="panel-consultants-img max-w-full h-auto"
                             style="mix-blend-mode: screen; opacity: 0.9; max-height: 120px; object-fit: contain;">
                    </div>
                    <div class="text-xs text-gray-400 leading-relaxed">
                        <p class="font-semibold text-gray-300 mb-1">Consultant Partner</p>
                        <p>No. 50-2, Jalan PJU 5/20D</p>
                        <p>The Strand, Kota Damansara</p>
                        <p>47810 Petaling Jaya, Selangor</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="text-center text-gray-300">
            <p>&copy; <?php echo date('Y'); ?> Zenith Property Consultancy. All rights reserved.</p>
        </div>
    </div>
</footer>

<style>
.panel-consultants-img {
    transition: opacity 0.3s ease, transform 0.3s ease;
}

.panel-consultants-img:hover {
    opacity: 1 !important;
    transform: scale(1.05);
}

@supports (mix-blend-mode: lighten) {
    .panel-consultants-img {
        mix-blend-mode: lighten;
    }
}
</style>

<style>
@keyframes slideUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.chat-widget-enter { animation: slideUp 0.3s ease-out; }
.chat-message-enter { animation: fadeIn 0.3s ease-out; }

#chatMessages::-webkit-scrollbar { width: 6px; }
#chatMessages::-webkit-scrollbar-track { background: #f1f1f1; }
#chatMessages::-webkit-scrollbar-thumb { background: #c7d2fe; border-radius: 3px; }
#chatMessages::-webkit-scrollbar-thumb:hover { background: #a5b4fc; }
#chatMessages { scroll-behavior: smooth; }
</style>

<button id="chatToggleBtn" onclick="toggleChat()" 
        class="fixed bottom-6 right-6 w-16 h-16 bg-gradient-to-br from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 text-white rounded-full shadow-2xl flex items-center justify-center transition-all hover:scale-110 z-50">
    <i class="fas fa-comments text-2xl"></i>
    <span class="absolute -top-1 -right-1 w-6 h-6 bg-green-500 text-white text-xs rounded-full flex items-center justify-center font-bold animate-pulse">AI</span>
</button>

<div id="chatWidget" class="fixed bottom-24 right-6 w-96 max-w-[calc(100vw-3rem)] bg-white rounded-2xl shadow-2xl hidden z-50 flex flex-col" style="height: 600px; max-height: calc(100vh - 8rem);">
    
    <!-- Header -->
    <div class="bg-gradient-to-r from-purple-600 to-blue-600 text-white p-5 rounded-t-2xl flex justify-between items-center">
        <div class="flex items-center">
            <div class="w-12 h-12 bg-white bg-opacity-20 rounded-full flex items-center justify-center mr-3">
                <i class="fas fa-robot text-2xl"></i>
            </div>
            <div>
                <h3 class="font-bold text-lg">Zenith AI</h3>
                <p class="text-xs text-purple-100 flex items-center">
                    <span class="w-2 h-2 bg-green-400 rounded-full mr-2 animate-pulse"></span>
                    Customer Assistant
                </p>
            </div>
        </div>
        <button onclick="toggleChat()" class="hover:bg-white hover:bg-opacity-20 rounded-full p-2 transition">
            <i class="fas fa-times text-xl"></i>
        </button>
    </div>
    
    <div id="chatMessages" class="flex-1 overflow-y-auto p-5 bg-gray-50 space-y-4">
        <div class="flex items-start space-x-2">
            <div class="w-8 h-8 bg-gradient-to-br from-purple-500 to-blue-500 rounded-full flex items-center justify-center flex-shrink-0">
                <i class="fas fa-robot text-white text-sm"></i>
            </div>
            <div class="flex-1">
                <div class="bg-white rounded-2xl rounded-tl-sm px-4 py-3 shadow-sm">
                    <p class="text-gray-800 text-sm">
                        👋 Hi! I'm your Zenith AI assistant. How can I help you today?
                    </p>
                </div>
                <span class="text-xs text-gray-400 mt-1 block">Just now</span>
            </div>
        </div>

        <div class="flex flex-wrap gap-2 my-4">
            <button onclick="quickAsk('What services do you offer?')" class="text-xs bg-white hover:bg-purple-50 text-purple-700 border border-purple-200 px-3 py-2 rounded-full transition shadow-sm">
                <i class="fas fa-cogs mr-1"></i>Services
            </button>
            <button onclick="quickAsk('What areas do you cover?')" class="text-xs bg-white hover:bg-blue-50 text-blue-700 border border-blue-200 px-3 py-2 rounded-full transition shadow-sm">
                <i class="fas fa-map-marker-alt mr-1"></i>Coverage
            </button>
            <button onclick="quickAsk('Tell me about your projects')" class="text-xs bg-white hover:bg-green-50 text-green-700 border border-green-200 px-3 py-2 rounded-full transition shadow-sm">
                <i class="fas fa-building mr-1"></i>Projects
            </button>
        </div>
    </div>
    
    <div class="border-t bg-white p-4 rounded-b-2xl">
        <div class="flex items-center space-x-2">
            <input type="text" id="chatInput" placeholder="Type your message..." 
                   class="flex-1 border border-gray-300 rounded-full px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500 text-sm"
                   onkeypress="if(event.key==='Enter') sendMessage()">
            <button onclick="sendMessage()" id="sendBtn"
                    class="bg-gradient-to-br from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 text-white p-3 rounded-full transition">
                <i class="fas fa-paper-plane"></i>
            </button>
        </div>
        <p class="text-xs text-gray-400 text-center mt-2">
             <span class="font-semibold text-purple-600">Zenith AI Assistant</span>
        </p>
    </div>
</div>

<script>
let isTyping = false;

function toggleChat() {
    const widget = document.getElementById('chatWidget');
    if (widget.classList.contains('hidden')) {
        widget.classList.remove('hidden');
        widget.classList.add('chat-widget-enter');
        document.getElementById('chatInput').focus();
    } else {
        widget.classList.add('hidden');
    }
}

function quickAsk(question) {
    document.getElementById('chatInput').value = question;
    sendMessage();
}

async function sendMessage() {
    const input = document.getElementById('chatInput');
    const message = input.value.trim();
    
    if (!message || isTyping) return;
    
    addMessage(message, 'user');
    input.value = '';
    isTyping = true;
    document.getElementById('sendBtn').disabled = true;
    
    showTyping();
    
    try {
        const response = await fetch('chatbot.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'message=' + encodeURIComponent(message)
        });
        
        const data = await response.json();
        hideTyping();
        addMessage(data.answer, 'bot');
    } catch (error) {
        hideTyping();
        addMessage('Sorry, something went wrong. Please try again.', 'bot');
        console.error('Chat error:', error);
    } finally {
        isTyping = false;
        document.getElementById('sendBtn').disabled = false;
        input.focus();
    }
}

function addMessage(text, sender) {
    const container = document.getElementById('chatMessages');
    const div = document.createElement('div');
    div.className = 'chat-message-enter';
    const time = new Date().toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });
    
    if (sender === 'user') {
        div.innerHTML = `
            <div class="flex items-start space-x-2 justify-end">
                <div class="flex-1 text-right">
                    <div class="inline-block bg-gradient-to-br from-purple-600 to-blue-600 text-white rounded-2xl rounded-tr-sm px-4 py-3 shadow-sm max-w-xs">
                        <p class="text-sm">${escapeHtml(text)}</p>
                    </div>
                    <span class="text-xs text-gray-400 mt-1 block">${time}</span>
                </div>
                <div class="w-8 h-8 bg-gray-300 rounded-full flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-user text-gray-600 text-sm"></i>
                </div>
            </div>
        `;
    } else {
        div.innerHTML = `
            <div class="flex items-start space-x-2">
                <div class="w-8 h-8 bg-gradient-to-br from-purple-500 to-blue-500 rounded-full flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-robot text-white text-sm"></i>
                </div>
                <div class="flex-1">
                    <div class="bg-white rounded-2xl rounded-tl-sm px-4 py-3 shadow-sm max-w-xs">
                        <p class="text-gray-800 text-sm">${escapeHtml(text)}</p>
                    </div>
                    <span class="text-xs text-gray-400 mt-1 block">${time}</span>
                </div>
            </div>
        `;
    }
    
    container.appendChild(div);
    container.scrollTop = container.scrollHeight;
}

function showTyping() {
    const div = document.createElement('div');
    div.id = 'typingIndicator';
    div.innerHTML = `
        <div class="flex items-start space-x-2">
            <div class="w-8 h-8 bg-gradient-to-br from-purple-500 to-blue-500 rounded-full flex items-center justify-center">
                <i class="fas fa-robot text-white text-sm"></i>
            </div>
            <div class="bg-white rounded-2xl px-4 py-3 shadow-sm">
                <div class="flex space-x-2">
                    <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce"></div>
                    <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0.2s"></div>
                    <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0.4s"></div>
                </div>
            </div>
        </div>
    `;
    document.getElementById('chatMessages').appendChild(div);
    document.getElementById('chatMessages').scrollTop = document.getElementById('chatMessages').scrollHeight;
}

function hideTyping() {
    const indicator = document.getElementById('typingIndicator');
    if (indicator) indicator.remove();
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

document.addEventListener("DOMContentLoaded", function () {
    const menuBtn = document.getElementById("mobile-menu-btn");
    const mobileMenu = document.getElementById("mobile-menu");
    const icon = menuBtn.querySelector("i");

    menuBtn.addEventListener("click", () => {
        mobileMenu.classList.toggle("hidden");
        if (mobileMenu.classList.contains("hidden")) {
            icon.classList.remove("fa-times");
            icon.classList.add("fa-bars");
        } else {
            icon.classList.remove("fa-bars");
            icon.classList.add("fa-times");
        }
    });
});

</script>

</body>
</html>
<?php endif; ?>