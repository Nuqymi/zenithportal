<?php
// Function to get all images for a project
function getProjectImages($image_url) {
    if (empty($image_url)) return [];
    
    $folder_path = dirname($image_url);
    if (!file_exists($folder_path) || !is_dir($folder_path)) {
        return file_exists($image_url) ? [$image_url] : [];
    }
    
    $images = glob($folder_path . '/*.{jpg,jpeg,png,JPG,JPEG,PNG}', GLOB_BRACE);
    return $images ?: [];
}

$stmt = $db->query("SELECT * FROM projects ORDER BY created_at DESC");
$projects = $stmt->fetchAll();

// Process projects to include all images
$projects_with_images = [];
foreach ($projects as $project) {
    $project['all_images'] = getProjectImages($project['image_url']);
    $projects_with_images[] = $project;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
        }
        
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        .filter-btn.active {
            background-color: #1e40af;
            color: white;
        }
        
        .project-card.hidden-filter {
            display: none;
        }
        
        .slider-image {
            transition: opacity 0.3s ease-in-out;
        }
        
        .slider-nav-btn {
            transition: all 0.2s ease;
        }
        
        .slider-nav-btn:hover {
            transform: scale(1.1);
        }
        
        .thumbnail-nav {
            display: flex;
            gap: 0.5rem;
            overflow-x: auto;
            scrollbar-width: thin;
        }
        
        .thumbnail-nav::-webkit-scrollbar {
            height: 4px;
        }
        
        .thumbnail-nav::-webkit-scrollbar-thumb {
            background: #cbd5e0;
            border-radius: 2px;
        }
        
        .thumbnail {
            min-width: 60px;
            height: 60px;
            cursor: pointer;
            border: 2px solid transparent;
            transition: all 0.2s;
        }
        
        .thumbnail:hover {
            border-color: #3b82f6;
        }
        
        .thumbnail.active {
            border-color: #1e40af;
            box-shadow: 0 0 0 2px rgba(30, 64, 175, 0.2);
        }
    </style>
</head>
<body class="bg-gray-50">

    <div class="relative overflow-hidden py-20">
        <img src="image/project.png" 
             alt="Background" 
             class="absolute inset-0 w-full h-full object-cover z-0">
        
        <div class="absolute inset-0 bg-gradient-to-b from-[#0a2540] to-[#1e40af] opacity-30 z-0"></div>
        
        <div class="max-w-7xl mx-auto px-4 relative z-10 text-white text-center">
            <h1 class="text-4xl md:text-6xl font-bold mb-6">Our Projects</h1>
            <div class="w-24 h-1 bg-yellow-400 mx-auto mb-6"></div>
            <p class="text-2xl md:text-3xl font-semibold mb-4">Your Petrol Station Project, We Execute It.</p>
            <p class="text-xl text-blue-100 max-w-3xl mx-auto">
                Showcasing our successful developments across Malaysia
            </p>
        </div>
    </div>

    <!-- Services Overview Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-16">
                <div class="inline-block px-4 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium mb-4">
                    Our Services
                </div>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">How We Execute Your Project</h2>
                <p class="text-gray-600 text-lg max-w-2xl mx-auto">
                    End-to-end project execution from site identification to completion
                </p>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl p-8 card-hover border-2 border-blue-200">
                    <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mb-6 mx-auto">
                        <i class="fas fa-search text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3 text-center">Site Identification</h3>
                    <p class="text-sm text-gray-700 text-center">Comprehensive feasibility study and site selection</p>
                </div>

                <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-xl p-8 card-hover border-2 border-green-200">
                    <div class="w-16 h-16 bg-green-600 rounded-full flex items-center justify-center mb-6 mx-auto">
                        <i class="fas fa-file-contract text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3 text-center">Investor Proposals</h3>
                    <p class="text-sm text-gray-700 text-center">Professional proposals for investors and oil companies</p>
                </div>

                <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl p-8 card-hover border-2 border-purple-200">
                    <div class="w-16 h-16 bg-purple-600 rounded-full flex items-center justify-center mb-6 mx-auto">
                        <i class="fas fa-clipboard-check text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3 text-center">Documentation & Permits</h3>
                    <p class="text-sm text-gray-700 text-center">Submission preparation, plans, and licensing</p>
                </div>

                <div class="bg-gradient-to-br from-orange-50 to-orange-100 rounded-xl p-8 card-hover border-2 border-orange-200">
                    <div class="w-16 h-16 bg-orange-600 rounded-full flex items-center justify-center mb-6 mx-auto">
                        <i class="fas fa-building text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3 text-center">Construction Coordination</h3>
                    <p class="text-sm text-gray-700 text-center">Full construction management, claims and progress tracking</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Partner Section -->
    <section class="py-20 bg-gradient-to-b from-[#0a2540] via-[#102b4a] to-[#1e40af] relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-[#FFD700]/15 via-transparent to-[#FFD700]/15 pointer-events-none"></div>
        
        <div class="relative z-10 max-w-7xl mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold text-[#FFD700] mb-6 drop-shadow-md tracking-wide">
                    WHY PARTNER WITH ZENITH?
                </h2>
                <div class="w-24 h-1 bg-[#FFD700] mx-auto rounded-full shadow-[0_0_15px_#FFD700]"></div>
            </div>

            <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-6 text-lg md:text-xl">
                <div class="flex items-center space-x-3 bg-white/5 backdrop-blur-sm p-4 rounded-xl hover:bg-white/10 transition">
                    <i class="fas fa-handshake text-[#FFD700] text-2xl"></i>
                    <p class="text-gray-100 md:text-gray-200">Developer-first mindset investor-aligned delivery</p>
                </div>

                <div class="flex items-center space-x-3 bg-white/5 backdrop-blur-sm p-4 rounded-xl hover:bg-white/10 transition">
                    <i class="fas fa-network-wired text-[#FFD700] text-2xl"></i>
                    <p class="text-gray-100 md:text-gray-200">Strong ecosystem: planners, engineers, authorities, oil brands</p>
                </div>

                <div class="flex items-center space-x-3 bg-white/5 backdrop-blur-sm p-4 rounded-xl hover:bg-white/10 transition">
                    <i class="fas fa-road text-[#FFD700] text-2xl"></i>
                    <p class="text-gray-100 md:text-gray-200">Rural & highway corridor expertise</p>
                </div>

                <div class="flex items-center space-x-3 bg-white/5 backdrop-blur-sm p-4 rounded-xl hover:bg-white/10 transition">
                    <i class="fas fa-bolt text-[#FFD700] text-2xl"></i>
                    <p class="text-gray-100 md:text-gray-200">Track record of compliance & speed</p>
                </div>

                <div class="flex items-center space-x-3 bg-white/5 backdrop-blur-sm p-4 rounded-xl hover:bg-white/10 transition sm:col-span-2 md:col-span-1">
                    <i class="fas fa-users text-[#FFD700] text-2xl"></i>
                    <p class="text-gray-100 md:text-gray-200">Strategic partnerships with ABR Jaya, BHPetrol & others</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Project Gallery Section -->
    <section class="py-20 bg-gradient-to-b from-[#fefcf5] via-[#fafafa] to-[#ffffff]">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-12">
                <div class="inline-block px-4 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium mb-4">
                    Project Portfolio
                </div>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Our Project Gallery</h2>
                <p class="text-gray-600 text-lg">Browse through our completed and ongoing developments</p>
            </div>

            <div class="flex flex-wrap justify-center gap-4 mb-12">
                <button onclick="filterProjects('all')" class="filter-btn active px-6 py-3 rounded-lg font-semibold border-2 border-blue-700 text-blue-700 hover:bg-blue-700 hover:text-white transition">
                    All Projects
                </button>
                <button onclick="filterProjects('upcoming')" class="filter-btn px-6 py-3 rounded-lg font-semibold border-2 border-blue-700 text-blue-700 hover:bg-blue-700 hover:text-white transition">
                    Upcoming
                </button>
                <button onclick="filterProjects('ongoing')" class="filter-btn px-6 py-3 rounded-lg font-semibold border-2 border-blue-700 text-blue-700 hover:bg-blue-700 hover:text-white transition">
                    Ongoing
                </button>
                <button onclick="filterProjects('completed')" class="filter-btn px-6 py-3 rounded-lg font-semibold border-2 border-blue-700 text-blue-700 hover:bg-blue-700 hover:text-white transition">
                    Completed
                </button>
            </div>

            <?php if (empty($projects_with_images)): ?>
                <div class="text-center py-16">
                    <i class="fas fa-folder-open text-6xl text-gray-300 mb-4"></i>
                    <p class="text-gray-500 text-lg">No projects to display at the moment.</p>
                </div>
            <?php else: ?>
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-10">
                    <?php foreach ($projects_with_images as $index => $project): 
                        $images = $project['all_images'];
                        $image_count = count($images);
                    ?>
                    <div class="project-card bg-white rounded-xl shadow-md overflow-hidden card-hover border border-gray-100 cursor-pointer"
                         data-status="<?php echo htmlspecialchars($project['status']); ?>"
                         onclick="openModal(<?php echo $index; ?>)">
                        <div class="h-56 bg-gray-100 flex items-center justify-center relative">
                            <?php if (!empty($images)): ?>
                                <div class="card-slider w-full h-full relative" id="card-slider-<?php echo $index; ?>">
                                    <?php foreach ($images as $img_index => $image): ?>
                                        <img src="<?php echo htmlspecialchars($image); ?>" 
                                             alt="<?php echo htmlspecialchars($project['title']); ?>" 
                                             class="slider-image w-full h-full object-cover absolute top-0 left-0 <?php echo $img_index === 0 ? 'opacity-100' : 'opacity-0'; ?>"
                                             data-index="<?php echo $img_index; ?>">
                                    <?php endforeach; ?>
                                    
                                    <?php if ($image_count > 1): ?>
                                        <button onclick="navigateCardSlider(event, <?php echo $index; ?>, -1)" 
                                                class="slider-nav-btn absolute left-2 top-1/2 -translate-y-1/2 bg-black bg-opacity-50 text-white w-8 h-8 rounded-full hover:bg-opacity-75 transition z-10">
                                            <i class="fas fa-chevron-left text-sm"></i>
                                        </button>
                                        <button onclick="navigateCardSlider(event, <?php echo $index; ?>, 1)" 
                                                class="slider-nav-btn absolute right-2 top-1/2 -translate-y-1/2 bg-black bg-opacity-50 text-white w-8 h-8 rounded-full hover:bg-opacity-75 transition z-10">
                                            <i class="fas fa-chevron-right text-sm"></i>
                                        </button>
                                        
                                        <div class="absolute bottom-2 right-2 bg-black bg-opacity-60 text-white text-xs px-2 py-1 rounded">
                                            <i class="fas fa-images mr-1"></i>
                                            <span><?php echo $image_count; ?></span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php else: ?>
                                <span class="text-gray-400"><i class="fas fa-image text-3xl"></i></span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-3">
                                <h3 class="text-xl font-semibold text-[#0a2540]"><?php echo htmlspecialchars($project['title']); ?></h3>
                                <span class="px-3 py-1 rounded-full text-xs font-medium 
                                    <?php echo $project['status'] === 'completed' ? 'bg-green-100 text-green-800' : ($project['status'] === 'ongoing' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800'); ?>">
                                    <?php echo ucfirst($project['status']); ?>
                                </span>
                            </div>
                            <p class="text-gray-600 mb-4"><?php echo htmlspecialchars($project['description']); ?></p>
                            <p class="text-sm text-gray-500">Category: <?php echo htmlspecialchars($project['category']); ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div id="emptyState" class="hidden text-center py-16">
                <i class="fas fa-filter text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-2xl font-semibold text-gray-600 mb-2">No Projects Found</h3>
                <p class="text-gray-500">No projects match the selected filter.</p>
            </div>
        </div>
    </section>
    <div id="projectModal" class="fixed inset-0 bg-black bg-opacity-80 hidden flex items-center justify-center z-50 transition-opacity duration-300 p-4">
        <div class="relative bg-white rounded-lg shadow-2xl max-w-4xl w-full overflow-hidden">
            <button onclick="closeModal()" class="absolute top-4 right-4 text-white bg-black bg-opacity-50 hover:bg-opacity-75 rounded-full w-10 h-10 flex items-center justify-center text-2xl z-20 transition">
                &times;
            </button>

            <div class="relative bg-gray-900">
                <div id="modalImageContainer" class="relative h-[500px] flex items-center justify-center">
                    <img id="modalImage" src="" alt="Project Image" class="w-full h-full object-contain transition-all duration-300">
                    
                    <div id="modalNoImage" class="hidden flex-col items-center justify-center text-gray-400">
                        <i class="fas fa-image text-8xl mb-4 opacity-30"></i>
                        <p class="text-xl font-medium">No Images Available</p>
                        <p class="text-sm mt-2 opacity-75">This project doesn't have any images yet</p>
                    </div>
                    
                    <button id="modalPrevBtn" onclick="prevModalImage()" class="absolute left-4 top-1/2 transform -translate-y-1/2 bg-black bg-opacity-50 hover:bg-opacity-75 text-white px-4 py-3 rounded-full transition">
                        <i class="fas fa-chevron-left text-xl"></i>
                    </button>
                    <button id="modalNextBtn" onclick="nextModalImage()" class="absolute right-4 top-1/2 transform -translate-y-1/2 bg-black bg-opacity-50 hover:bg-opacity-75 text-white px-4 py-3 rounded-full transition">
                        <i class="fas fa-chevron-right text-xl"></i>
                    </button>
                    
                    <div id="modalImageCounterDiv" class="absolute top-4 left-4 bg-black bg-opacity-60 text-white px-3 py-2 rounded-lg text-sm">
                        <span id="modalImageCounter">1 / 1</span>
                    </div>
                </div>
                
                <div id="thumbnailContainer" class="thumbnail-nav p-4 bg-gray-800"></div>
            </div>

            <div class="p-6 text-center bg-white">
                <h3 id="modalTitle" class="text-2xl font-semibold text-[#0a2540] mb-2"></h3>
                <p id="modalDescription" class="text-gray-600 mb-3"></p>
                <div class="flex justify-center items-center gap-3">
                    <span id="modalStatus" class="inline-block px-3 py-1 rounded-full text-sm font-medium"></span>
                    <span id="modalCategory" class="inline-block px-3 py-1 rounded-full text-sm bg-gray-100 text-gray-700"></span>
                </div>
            </div>

            <div class="flex justify-between items-center p-4 bg-gray-50 border-t">
                <button onclick="prevProject()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    <i class="fas fa-arrow-left mr-2"></i>Previous Project
                </button>
                <span class="text-sm text-gray-600">
                    Project <span id="modalProjectNumber">1</span> of <span id="modalTotalProjects">1</span>
                </span>
                <button onclick="nextProject()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    Next Project<i class="fas fa-arrow-right ml-2"></i>
                </button>
            </div>
        </div>
    </div>

    <script>
    const projects = <?php echo json_encode($projects_with_images); ?>;
    let currentProjectIndex = 0;
    let currentImageIndex = 0;
    let cardSliderIndices = {};
    let currentFilter = 'all';
    let filteredProjects = [...projects];

    function filterProjects(status) {
        currentFilter = status;
        const cards = document.querySelectorAll('.project-card');
        const filterButtons = document.querySelectorAll('.filter-btn');
        let visibleCount = 0;

        filterButtons.forEach(btn => btn.classList.remove('active'));
        event.target.classList.add('active');

        if (status === 'all') {
            filteredProjects = [...projects];
        } else {
            filteredProjects = projects.filter(project => project.status === status);
        }

        cards.forEach(card => {
            if (status === 'all' || card.dataset.status === status) {
                card.classList.remove('hidden-filter');
                visibleCount++;
            } else {
                card.classList.add('hidden-filter');
            }
        });

        const emptyState = document.getElementById('emptyState');
        const projectsGrid = document.querySelector('.grid');
        
        if (visibleCount === 0) {
            emptyState.classList.remove('hidden');
            if (projectsGrid) projectsGrid.classList.add('hidden');
        } else {
            emptyState.classList.add('hidden');
            if (projectsGrid) projectsGrid.classList.remove('hidden');
        }
    }

    function navigateCardSlider(event, projectIndex, direction) {
        event.stopPropagation();
        
        if (!cardSliderIndices[projectIndex]) {
            cardSliderIndices[projectIndex] = 0;
        }
        
        const slider = document.getElementById('card-slider-' + projectIndex);
        const images = slider.querySelectorAll('.slider-image');
        
        images[cardSliderIndices[projectIndex]].classList.remove('opacity-100');
        images[cardSliderIndices[projectIndex]].classList.add('opacity-0');
        
        cardSliderIndices[projectIndex] += direction;
        if (cardSliderIndices[projectIndex] < 0) {
            cardSliderIndices[projectIndex] = images.length - 1;
        } else if (cardSliderIndices[projectIndex] >= images.length) {
            cardSliderIndices[projectIndex] = 0;
        }
        
        images[cardSliderIndices[projectIndex]].classList.remove('opacity-0');
        images[cardSliderIndices[projectIndex]].classList.add('opacity-100');
    }

    function openModal(index) {
        const clickedProject = projects[index];
        const filteredIndex = filteredProjects.findIndex(p => 
            p.title === clickedProject.title && 
            p.description === clickedProject.description &&
            p.status === clickedProject.status
        );
        
        if (filteredIndex !== -1) {
            currentProjectIndex = filteredIndex;
        } else {
            currentProjectIndex = 0;
        }
        
        currentImageIndex = 0;
        updateModal();
        const modal = document.getElementById('projectModal');
        modal.classList.remove('hidden');
        setTimeout(() => modal.classList.add('opacity-100'), 10);
    }

    function closeModal() {
        const modal = document.getElementById('projectModal');
        modal.classList.remove('opacity-100');
        setTimeout(() => modal.classList.add('hidden'), 200);
    }

    function nextProject() {
        currentProjectIndex = (currentProjectIndex + 1) % filteredProjects.length;
        currentImageIndex = 0;
        updateModal();
    }

    function prevProject() {
        currentProjectIndex = (currentProjectIndex - 1 + filteredProjects.length) % filteredProjects.length;
        currentImageIndex = 0;
        updateModal();
    }

    function nextModalImage() {
        const project = filteredProjects[currentProjectIndex];
        if (project.all_images && project.all_images.length > 1) {
            currentImageIndex = (currentImageIndex + 1) % project.all_images.length;
            updateModalImage();
        }
    }

    function prevModalImage() {
        const project = filteredProjects[currentProjectIndex];
        if (project.all_images && project.all_images.length > 1) {
            currentImageIndex = (currentImageIndex - 1 + project.all_images.length) % project.all_images.length;
            updateModalImage();
        }
    }

    function updateModal() {
        const project = filteredProjects[currentProjectIndex];
        
        document.getElementById('modalTitle').textContent = project.title;
        document.getElementById('modalDescription').textContent = project.description;
        document.getElementById('modalCategory').textContent = 'Category: ' + project.category;
        document.getElementById('modalProjectNumber').textContent = currentProjectIndex + 1;
        document.getElementById('modalTotalProjects').textContent = filteredProjects.length;
        
        const statusEl = document.getElementById('modalStatus');
        statusEl.textContent = project.status.charAt(0).toUpperCase() + project.status.slice(1);
        statusEl.className = 'inline-block px-3 py-1 rounded-full text-sm font-medium';
        
        if (project.status === 'completed') {
            statusEl.classList.add('bg-green-100', 'text-green-800');
        } else if (project.status === 'ongoing') {
            statusEl.classList.add('bg-blue-100', 'text-blue-800');
        } else {
            statusEl.classList.add('bg-yellow-100', 'text-yellow-800');
        }
        
        // Clear and create thumbnails
        const thumbnailContainer = document.getElementById('thumbnailContainer');
        thumbnailContainer.innerHTML = '';
        
        const images = project.all_images || [];
        
        if (images.length > 0) {
            images.forEach((img, index) => {
                const thumb = document.createElement('img');
                thumb.src = img;
                thumb.className = 'thumbnail rounded-lg object-cover ' + (index === 0 ? 'active' : '');
                thumb.onclick = () => {
                    currentImageIndex = index;
                    updateModalImage();
                };
                thumbnailContainer.appendChild(thumb);
            });
        }
        
        updateModalImage();
    }

    function updateModalImage() {
        const project = filteredProjects[currentProjectIndex];
        const images = project.all_images || [];
        
        const modalImage = document.getElementById('modalImage');
        const modalNoImage = document.getElementById('modalNoImage');
        const modalPrevBtn = document.getElementById('modalPrevBtn');
        const modalNextBtn = document.getElementById('modalNextBtn');
        const modalImageCounterDiv = document.getElementById('modalImageCounterDiv');
        const thumbnailContainer = document.getElementById('thumbnailContainer');
        
        if (images.length > 0) {
            modalImage.classList.remove('hidden');
            modalImage.src = images[currentImageIndex];
            modalNoImage.classList.add('hidden');
            modalNoImage.classList.remove('flex');
            
            modalImageCounterDiv.classList.remove('hidden');
            thumbnailContainer.classList.remove('hidden');
            document.getElementById('modalImageCounter').textContent = `${currentImageIndex + 1} / ${images.length}`;
            
            if (images.length > 1) {
                modalPrevBtn.classList.remove('hidden');
                modalNextBtn.classList.remove('hidden');
            } else {
                modalPrevBtn.classList.add('hidden');
                modalNextBtn.classList.add('hidden');
            }
            
            const thumbnails = document.querySelectorAll('.thumbnail');
            thumbnails.forEach((thumb, index) => {
                if (index === currentImageIndex) {
                    thumb.classList.add('active');
                } else {
                    thumb.classList.remove('active');
                }
            });
        } else {
            modalImage.classList.add('hidden');
            modalImage.src = '';
            modalNoImage.classList.remove('hidden');
            modalNoImage.classList.add('flex');
            
            modalPrevBtn.classList.add('hidden');
            modalNextBtn.classList.add('hidden');
            modalImageCounterDiv.classList.add('hidden');
            thumbnailContainer.classList.add('hidden');
        }
    }

    document.getElementById('projectModal').addEventListener('click', (e) => {
        if (e.target.id === 'projectModal') closeModal();
    });

    document.addEventListener('keydown', (e) => {
        const modal = document.getElementById('projectModal');
        if (!modal.classList.contains('hidden')) {
            if (e.key === 'Escape') closeModal();
            if (e.key === 'ArrowLeft') prevModalImage();
            if (e.key === 'ArrowRight') nextModalImage();
        }
    });
    </script>

</body>
</html>