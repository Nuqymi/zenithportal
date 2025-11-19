<?php
$stmt = $db->query("SELECT field_name, field_value FROM company_info");
$company_info = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

$stmt = $db->query("SELECT * FROM projects ORDER BY created_at DESC LIMIT 3");
$featured_projects = $stmt->fetchAll();

$stmt = $db->query("SELECT * FROM services LIMIT 3");
$services = $stmt->fetchAll();

$stmt = $db->query("SELECT * FROM projects WHERE image_url IS NOT NULL AND image_url != '' ORDER BY created_at DESC LIMIT 5");
$slider_projects = $stmt->fetchAll();
?>

<section class="bg-gradient-to-r from-primary to-secondary text-white py-20">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div>
                <h1 class="text-4xl md:text-6xl font-bold mb-6">
                     <?php echo $company_info['company_description'] ?? 'From Land to Station. From Paper to Approval.'; ?>
                </h1>
                <p class="text-xl mb-8 text-gray-300">
                     <?php echo $company_info['hero_subtitle'] ?? 'Comprehensive property development consultation for achieving your development goals with expert guidance and regulatory expertise.'; ?>
                </p>

                <div class="flex flex-wrap gap-4 justify-center md:justify-start">
                    <a href="?page=contact" class="bg-accent hover:bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold transition">
                        Book Free Consultation
                    </a>
                    <a href="?page=services" class="border border-white hover:bg-white hover:text-primary text-white px-8 py-3 rounded-lg font-semibold transition">
                        Explore Services
                    </a>
                </div>
            </div>
            
            <div class="relative">
                <?php if (!empty($slider_projects)): ?>
                <div class="relative h-96 rounded-lg overflow-hidden shadow-2xl">
                    <div class="project-slider relative w-full h-full">
                        <?php foreach ($slider_projects as $index => $project): ?>
                        <div class="slider-item absolute inset-0 transition-opacity duration-500 <?php echo $index === 0 ? 'opacity-100' : 'opacity-0'; ?>" data-index="<?php echo $index; ?>">
                            <img src="<?php echo htmlspecialchars($project['image_url']); ?>" 
                                 alt="<?php echo htmlspecialchars($project['title']); ?>" 
                                 class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent"></div>
                            <div class="absolute bottom-0 left-0 right-0 p-6">
                                <h3 class="text-white text-xl font-semibold mb-2"><?php echo htmlspecialchars($project['title']); ?></h3>
                                <p class="text-gray-200 text-sm mb-2"><?php echo htmlspecialchars($project['category']); ?></p>
                                <span class="inline-block px-3 py-1 bg-accent text-white text-xs rounded-full">
                                    <?php echo ucfirst($project['status']); ?>
                                </span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <?php if (count($slider_projects) > 1): ?>
                    <div class="absolute top-1/2 left-4 transform -translate-y-1/2 z-10">
                        <button onclick="prevSlide()" class="bg-black bg-opacity-50 hover:bg-opacity-75 text-white p-3 rounded-full transition-all duration-200">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                    </div>
                    <div class="absolute top-1/2 right-4 transform -translate-y-1/2 z-10">
                        <button onclick="nextSlide()" class="bg-black bg-opacity-50 hover:bg-opacity-75 text-white p-3 rounded-full transition-all duration-200">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                    
                    <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex space-x-2 z-10">
                        <?php foreach ($slider_projects as $index => $project): ?>
                        <button onclick="goToSlide(<?php echo $index; ?>)" 
                                class="slider-dot w-3 h-3 rounded-full transition-all duration-200 <?php echo $index === 0 ? 'bg-accent' : 'bg-white bg-opacity-50'; ?>" 
                                data-index="<?php echo $index; ?>"></button>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                    
                    <div class="absolute top-4 left-4 bg-black bg-opacity-50 text-white px-3 py-1 rounded-full text-sm">
                        <i class="fas fa-images mr-1"></i>
                        <?php echo count($slider_projects); ?> Projects
                    </div>
                </div>
                <?php else: ?>
                <div class="bg-gray-400 h-96 rounded-lg flex items-center justify-center">
                    <div class="text-center">
                        <i class="fas fa-building text-6xl text-gray-600 mb-4"></i>
                        <span class="text-gray-600 block">Project Development Showcase</span>
                        <p class="text-gray-500 text-sm mt-2">Add projects with images in admin panel</p>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

        <section class="relative py-20 bg-cover bg-center" style="background-image: url('image/home_background.png');">
        <div class="relative max-w-7xl mx-auto px-4 text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Our Core Services</h2>
            <p class="text-gray-100 text-lg">
            <?php echo $company_info['services_subtitle'] ?? 'Comprehensive solutions for your development needs'; ?>
            </p>
        </div>
        <div class="grid md:grid-cols-3 gap-8">
            <?php foreach ($services as $service): ?>
            <div class="text-center p-8 bg-white rounded-lg shadow-lg hover:shadow-xl transition">
                <div class="w-16 h-16 bg-accent rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-<?php echo $service['icon']; ?> text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold mb-4 text-primary"><?php echo htmlspecialchars($service['title']); ?></h3>
                <p class="text-secondary mb-6"><?php echo htmlspecialchars($service['description']); ?></p>
               <?php
                $link = '?page=services';

                if (stripos($service['title'], 'Project') !== false) {
                    $link = '?page=project-management';
                } elseif (stripos($service['title'], 'Land') !== false) {
                    $link = '?page=land-advisory';
                }
                ?>
                <a href="<?php echo $link; ?>" class="text-accent hover:underline font-semibold">Learn More →</a>

            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="min-h-screen flex items-center bg-cover bg-center bg-no-repeat relative" 
         style="background-image: url('image/about_us.png');">
    <div class="absolute inset-0 bg-black/40"></div> 
    <div class="relative max-w-7xl mx-auto px-4 z-10">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div class="relative">
                <?php if (!empty($company_info['about_image']) && file_exists($company_info['about_image'])): ?>
                <div class="relative rounded-lg overflow-hidden shadow-lg">
                    <img src="<?php echo htmlspecialchars($company_info['about_image']); ?>" 
                         alt="About Zenith" 
                         class="class=w-full h-auto rounded-lg">
                </div>
                <?php else: ?>
                <div class="bg-gray-400 h-96 rounded-lg flex items-center justify-center">
                    <div class="text-center">
                        <i class="fas fa-camera text-4xl text-gray-600 mb-4"></i>
                        <span class="text-gray-600 block">About Zenith Image</span>
                        <p class="text-gray-500 text-sm mt-2">Upload image in Company Info</p>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            <div>
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">About Zenith</h2>
                <p class="text-white/90 text-lg mb-6">
                    <?php echo $company_info['about_paragraph_1'] ?? 'Founded by industry expert Sohail Zenith, our consultancy streamlines development approvals, planning, and project management solutions.'; ?>
                </p>
                <a href="?page=about-us" class="bg-primary hover:bg-gray-800 text-white px-8 py-3 rounded-lg font-semibold transition">
                    Learn More
                </a>
            </div>
        </div>
    </div>
    </section>
<section class="py-20">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-primary mb-4">Featured Projects</h2>
            <p class="text-secondary text-lg">
                <?php echo $company_info['featured_projects_subtitle'] ?? 'Showcasing our successful development projects'; ?>
            </p>
        </div>
        
        <?php if (!empty($featured_projects)): ?>
        <div class="grid md:grid-cols-3 gap-8">
            <?php foreach ($featured_projects as $project): ?>
            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300 group">
                <div class="relative h-48 overflow-hidden">
                    <?php if (!empty($project['image_url']) && file_exists($project['image_url'])): ?>
                        <img src="<?php echo htmlspecialchars($project['image_url']); ?>" 
                             alt="<?php echo htmlspecialchars($project['title']); ?>" 
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition-all duration-300"></div>
                    <?php else: ?>
                        <div class="w-full h-full bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center">
                            <div class="text-center">
                                <i class="fas fa-image text-gray-400 text-3xl mb-2"></i>
                                <p class="text-gray-500 text-sm">No Image</p>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <div class="absolute top-4 right-4">
                        <span class="bg-<?php echo $project['status'] === 'completed' ? 'green' : ($project['status'] === 'ongoing' ? 'blue' : 'yellow'); ?>-500 text-white px-3 py-1 rounded-full text-xs font-semibold shadow-lg">
                            <?php echo ucfirst($project['status']); ?>
                        </span>
                    </div>
                    
                    <div class="absolute top-4 left-4">
                        <span class="bg-black bg-opacity-50 text-white px-2 py-1 rounded text-xs">
                            <?php echo htmlspecialchars($project['category']); ?>
                        </span>
                    </div>
                </div>
                
                <div class="p-6">
                    <div class="flex justify-between items-start mb-3">
                        <h3 class="text-xl font-semibold text-primary group-hover:text-accent transition-colors duration-300">
                            <?php echo htmlspecialchars($project['title']); ?>
                        </h3>
                    </div>
                    
                    <p class="text-secondary mb-4 line-clamp-3">
                        <?php echo htmlspecialchars(strlen($project['description']) > 120 ? substr($project['description'], 0, 120) . '...' : $project['description']); ?>
                    </p>
                    
                    <div class="flex justify-between items-center text-sm">
                        <div class="flex items-center text-gray-500">
                            <i class="fas fa-calendar mr-1"></i>
                            <?php echo date('M Y', strtotime($project['created_at'])); ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-16">
            <div class="bg-gray-100 rounded-full w-24 h-24 flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-folder-open text-4xl text-gray-400"></i>
            </div>
            <h3 class="text-xl font-semibold text-gray-600 mb-2">No Featured Projects Yet</h3>
            <p class="text-gray-500 mb-6">Projects will appear here once added through the admin panel.</p>
            <a href="?page=contact" class="text-accent hover:underline">Contact us about your project →</a>
        </div>
        <?php endif; ?>
        
        <div class="text-center mt-12">
            <a href="?page=project-management" class="bg-accent hover:bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold transition-all duration-300 inline-flex items-center">
                View All Projects
                <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>
</section>

<section class="bg-primary text-white py-20">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h2 class="text-3xl md:text-4xl font-bold mb-6">
            <?php echo $company_info['cta_title'] ?? 'Ready to Start Your Project?'; ?>
        </h2>
        <p class="text-xl text-gray-300 mb-8">
            <?php echo $company_info['cta_subtitle'] ?? 'Get expert consultation and streamlined development approvals for your development needs'; ?>
        </p>
        <a href="?page=contact" class="bg-accent hover:bg-blue-600 text-white px-8 py-4 rounded-lg font-semibold text-lg transition-all duration-300 inline-flex items-center">
            Book Free Consultation
            <i class="fas fa-calendar-check ml-2"></i>
        </a>
    </div>
</section>

<script>
let currentSlide = 0;
const slides = document.querySelectorAll('.slider-item');
const dots = document.querySelectorAll('.slider-dot');
const totalSlides = slides.length;

function showSlide(index) {
    slides.forEach(slide => {
        slide.classList.remove('opacity-100');
        slide.classList.add('opacity-0');
    });
    
    dots.forEach(dot => {
        dot.classList.remove('bg-accent');
        dot.classList.add('bg-white', 'bg-opacity-50');
    });
    
    if (slides[index]) {
        slides[index].classList.remove('opacity-0');
        slides[index].classList.add('opacity-100');
    }
    
    if (dots[index]) {
        dots[index].classList.remove('bg-white', 'bg-opacity-50');
        dots[index].classList.add('bg-accent');
    }
}

function nextSlide() {
    currentSlide = (currentSlide + 1) % totalSlides;
    showSlide(currentSlide);
}

function prevSlide() {
    currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
    showSlide(currentSlide);
}

function goToSlide(index) {
    currentSlide = index;
    showSlide(currentSlide);
}

if (totalSlides > 1) {
    setInterval(() => {
        nextSlide();
    }, 5000);
}

const sliderContainer = document.querySelector('.project-slider');
let autoSlideInterval;

function startAutoSlide() {
    if (totalSlides > 1) {
        autoSlideInterval = setInterval(() => {
            nextSlide();
        }, 5000);
    }
}

function stopAutoSlide() {
    clearInterval(autoSlideInterval);
}

if (sliderContainer) {
    sliderContainer.addEventListener('mouseenter', stopAutoSlide);
    sliderContainer.addEventListener('mouseleave', startAutoSlide);
    
    startAutoSlide();
}

document.addEventListener('keydown', function(e) {
    if (totalSlides > 1) {
        if (e.key === 'ArrowLeft') {
            prevSlide();
        } else if (e.key === 'ArrowRight') {
            nextSlide();
        }
    }
});

let touchStartX = 0;
let touchEndX = 0;

if (sliderContainer) {
    sliderContainer.addEventListener('touchstart', e => {
        touchStartX = e.changedTouches[0].screenX;
    });

    sliderContainer.addEventListener('touchend', e => {
        touchEndX = e.changedTouches[0].screenX;
        handleSwipe();
    });
}

function handleSwipe() {
    if (totalSlides > 1) {
        const swipeThreshold = 50;
        const diff = touchStartX - touchEndX;
        
        if (Math.abs(diff) > swipeThreshold) {
            if (diff > 0) {
                nextSlide(); // Swipe left - next slide
            } else {
                prevSlide(); // Swipe right - previous slide
            }
        }
    }
}

// Smooth scroll for internal links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Add loading animation for images
document.addEventListener('DOMContentLoaded', function() {
    const images = document.querySelectorAll('img');
    
    images.forEach(img => {
        img.addEventListener('load', function() {
            this.classList.add('loaded');
        });
        
        // Add error handling
        img.addEventListener('error', function() {
            this.src = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHZpZXdCb3g9IjAgMCA0MCA0MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjQwIiBoZWlnaHQ9IjQwIiBmaWxsPSIjRjNGNEY2Ii8+CjxwYXRoIGQ9Ik0yMCAyNkM5LjUgMjYgMSAxNy41IDEgN0MxIDMuNSA0IDEgOCAxSDMyQzM2IDEgMzkgMy41IDM5IDdDMzkgMTcuNSAzMC41IDI2IDIwIDI2WiIgZmlsbD0iIzlDQTNBRiIvPgo8L3N2Zz4K';
            this.alt = 'Image not found';
        });
    });
});

console.log('Enhanced Zenith Homepage loaded successfully');
</script>

<style>
.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.slider-item {
    transition: opacity 0.5s ease-in-out;
}

.slider-dot {
    transition: all 0.3s ease;
}

.slider-dot:hover {
    transform: scale(1.2);
}

img.loaded {
    animation: fadeIn 0.3s ease-in;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.group:hover .group-hover\:scale-110 {
    transform: scale(1.1);
}

.group:hover .group-hover\:translate-x-1 {
    transform: translateX(0.25rem);
}

.group:hover .group-hover\:translate-y-0 {
    transform: translateY(0);
}

.group:hover .group-hover\:opacity-100 {
    opacity: 1;
}

.group:hover .group-hover\:bg-opacity-20 {
    background-color: rgba(0, 0, 0, 0.2);
}

.group:hover .group-hover\:text-accent {
    color: #3b82f6;
}

@media (max-width: 768px) {
    .slider-item h3 {
        font-size: 1rem;
    }
    
    .slider-item p {
        font-size: 0.875rem;
    }
    
    .absolute.top-1\/2 {
        top: 45%;
    }
}
</style>