<?php
$stmt = $db->query("SELECT * FROM services WHERE category = 'project_management_consultancy' ORDER BY created_at");
$project_services = $stmt->fetchAll();
?>

<div class="bg-primary text-white py-16">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-accent rounded-full mb-6">
                <i class="fas fa-clipboard-list text-3xl"></i>
            </div>
            <h1 class="text-4xl md:text-5xl font-bold mb-4">Project Management Consultancy</h1>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                End-to-end project guidance from conception to completion, ensuring your development projects stay on track, on time, and within budget.
            </p>
        </div>
    </div>
</div>

<section class="py-20">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-primary mb-4">Our Project Management Services</h2>
            <p class="text-secondary text-lg max-w-2xl mx-auto">
                Comprehensive project management solutions tailored to your development needs and objectives.
            </p>
        </div>
        
        <?php if (!empty($project_services)): ?>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($project_services as $service): ?>
            <div class="bg-white p-8 rounded-lg shadow-lg hover:shadow-xl transition-all duration-300 group">
                <div class="w-16 h-16 bg-accent rounded-full flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-<?php echo $service['icon']; ?> text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold mb-4 text-primary text-center"><?php echo htmlspecialchars($service['title']); ?></h3>
                <p class="text-secondary text-center mb-6"><?php echo htmlspecialchars($service['description']); ?></p>
                <div class="text-center">
                    <button class="text-accent hover:text-blue-600 font-semibold transition-colors duration-300">
                        Learn More →
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-16">
            <i class="fas fa-tasks text-6xl text-gray-400 mb-6"></i>
            <h3 class="text-2xl font-semibold text-gray-600 mb-4">Project Management Services Coming Soon</h3>
            <p class="text-gray-500 mb-8">We're preparing comprehensive project management consultancy services.</p>
            <a href="?page=contact" class="bg-accent hover:bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold transition">
                Contact Us for Details
            </a>
        </div>
        <?php endif; ?>
    </div>
</section>

<section class="py-20 bg-gray-100">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-primary mb-4">Project Management Phases</h2>
            <p class="text-secondary text-lg">Structured approach to successful project delivery</p>
        </div>
        
        <div class="grid md:grid-cols-5 gap-6">
            <div class="text-center">
                <div class="w-20 h-20 bg-accent rounded-full flex items-center justify-center mx-auto mb-6 relative">
                    <i class="fas fa-lightbulb text-white text-2xl"></i>
                    <div class="absolute -right-4 top-1/2 transform -translate-y-1/2 hidden md:block">
                        <i class="fas fa-arrow-right text-accent text-xl"></i>
                    </div>
                </div>
                <h3 class="text-lg font-semibold mb-3 text-primary">Initiation</h3>
                <p class="text-secondary text-sm">Project scope definition and feasibility analysis</p>
            </div>

            <div class="text-center">
                <div class="w-20 h-20 bg-accent rounded-full flex items-center justify-center mx-auto mb-6 relative">
                    <i class="fas fa-drafting-compass text-white text-2xl"></i>
                    <div class="absolute -right-4 top-1/2 transform -translate-y-1/2 hidden md:block">
                        <i class="fas fa-arrow-right text-accent text-xl"></i>
                    </div>
                </div>
                <h3 class="text-lg font-semibold mb-3 text-primary">Planning</h3>
                <p class="text-secondary text-sm">Detailed project planning and resource allocation</p>
            </div>

            <div class="text-center">
                <div class="w-20 h-20 bg-accent rounded-full flex items-center justify-center mx-auto mb-6 relative">
                    <i class="fas fa-hammer text-white text-2xl"></i>
                    <div class="absolute -right-4 top-1/2 transform -translate-y-1/2 hidden md:block">
                        <i class="fas fa-arrow-right text-accent text-xl"></i>
                    </div>
                </div>
                <h3 class="text-lg font-semibold mb-3 text-primary">Execution</h3>
                <p class="text-secondary text-sm">Project implementation and progress monitoring</p>
            </div>

            <div class="text-center">
                <div class="w-20 h-20 bg-accent rounded-full flex items-center justify-center mx-auto mb-6 relative">
                    <i class="fas fa-chart-line text-white text-2xl"></i>
                    <div class="absolute -right-4 top-1/2 transform -translate-y-1/2 hidden md:block">
                        <i class="fas fa-arrow-right text-accent text-xl"></i>
                    </div>
                </div>
                <h3 class="text-lg font-semibold mb-3 text-primary">Monitoring</h3>
                <p class="text-secondary text-sm">Quality control and performance tracking</p>
            </div>

            <div class="text-center">
                <div class="w-20 h-20 bg-green-500 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-flag-checkered text-white text-2xl"></i>
                </div>
                <h3 class="text-lg font-semibold mb-3 text-primary">Closure</h3>
                <p class="text-secondary text-sm">Project completion and handover</p>
            </div>
        </div>
    </div>
</section>

<section class="py-20">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-3xl md:text-4xl font-bold text-primary mb-6">Comprehensive Project Management</h2>
                <p class="text-secondary text-lg mb-8">
                    Our project management approach combines industry best practices with local market expertise to deliver successful outcomes.
                </p>

                <div class="grid md:grid-cols-2 gap-6">
                    <div class="flex items-start">
                        <div class="w-8 h-8 bg-accent rounded-lg flex items-center justify-center mr-3 flex-shrink-0 mt-1">
                            <i class="fas fa-award text-white text-sm"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-primary mb-1">Quality Assurance</h3>
                            <p class="text-secondary text-sm">Continuous quality monitoring and control</p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <div class="w-8 h-8 bg-accent rounded-lg flex items-center justify-center mr-3 flex-shrink-0 mt-1">
                            <i class="fas fa-users text-white text-sm"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-primary mb-1">Team Coordination</h3>
                            <p class="text-secondary text-sm">Expert coordination of all project stakeholders</p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <div class="w-8 h-8 bg-accent rounded-lg flex items-center justify-center mr-3 flex-shrink-0 mt-1">
                            <i class="fas fa-calendar-check text-white text-sm"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-primary mb-1">Timeline Management</h3>
                            <p class="text-secondary text-sm">Strict adherence to project schedules</p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <div class="w-8 h-8 bg-accent rounded-lg flex items-center justify-center mr-3 flex-shrink-0 mt-1">
                            <i class="fas fa-dollar-sign text-white text-sm"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-primary mb-1">Budget Control</h3>
                            <p class="text-secondary text-sm">Rigorous budget monitoring and control</p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <div class="w-8 h-8 bg-accent rounded-lg flex items-center justify-center mr-3 flex-shrink-0 mt-1">
                            <i class="fas fa-shield-alt text-white text-sm"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-primary mb-1">Risk Management</h3>
                            <p class="text-secondary text-sm">Proactive risk identification and mitigation</p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <div class="w-8 h-8 bg-accent rounded-lg flex items-center justify-center mr-3 flex-shrink-0 mt-1">
                            <i class="fas fa-chart-bar text-white text-sm"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-primary mb-1">Progress Reporting</h3>
                            <p class="text-secondary text-sm">Regular detailed progress reports</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-gray-400 h-96 rounded-lg flex items-center justify-center">
                <span class="text-gray-600">Project Management Process Illustration</span>
            </div>
        </div>
    </div>
</section>

<section class="bg-primary text-white py-20">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h2 class="text-3xl md:text-4xl font-bold mb-6">Ready to Streamline Your Project?</h2>
        <p class="text-xl text-gray-300 mb-8">
            Partner with us for expert project management that delivers results on time and within budget.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="?page=contact" class="bg-accent hover:bg-blue-600 text-white px-8 py-4 rounded-lg font-semibold text-lg transition">
                Start Your Project
            </a>
            <a href="?page=land_advisory" class="border border-white hover:bg-white hover:text-primary text-white px-8 py-4 rounded-lg font-semibold text-lg transition">
                Explore Land Advisory
            </a>
        </div>
    </div>
</section>
