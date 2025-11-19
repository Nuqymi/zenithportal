<?php
$stmt = $db->query("SELECT * FROM services WHERE category = 'land_advisory' ORDER BY created_at");
$advisory_services = $stmt->fetchAll();
?>

<div class="bg-primary text-white py-16">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-accent rounded-full mb-6">
                <i class="fas fa-map-marked-alt text-3xl"></i>
            </div>
            <h1 class="text-4xl md:text-5xl font-bold mb-4">Land & Investment Advisory</h1>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                Strategic investment guidance and feasibility analysis for land acquisition and property development opportunities.
            </p>
        </div>
    </div>
</div>

<!-- Services Overview -->
<section class="py-20">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-primary mb-4">Our Advisory Services</h2>
            <p class="text-secondary text-lg max-w-2xl mx-auto">
                Expert analysis and strategic guidance for informed land investment decisions and development opportunities.
            </p>
        </div>
        
        <?php if (!empty($advisory_services)): ?>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($advisory_services as $service): ?>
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
            <i class="fas fa-chart-line text-6xl text-gray-400 mb-6"></i>
            <h3 class="text-2xl font-semibold text-gray-600 mb-4">Advisory Services Coming Soon</h3>
            <p class="text-gray-500 mb-8">We're preparing comprehensive land and investment advisory services.</p>
            <a href="?page=contact" class="bg-accent hover:bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold transition">
                Contact Us for Details
            </a>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- Investment Analysis Process -->
<section class="py-20 bg-gray-100">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-primary mb-4">Our Analysis Process</h2>
            <p class="text-secondary text-lg">Comprehensive investment evaluation methodology</p>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="bg-white p-6 rounded-lg shadow-lg text-center">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-search text-blue-600 text-2xl"></i>
                </div>
                <h3 class="text-lg font-semibold mb-3 text-primary">Market Research</h3>
                <p class="text-secondary text-sm">Comprehensive market analysis and trend evaluation</p>
            </div>
            
            <div class="bg-white p-6 rounded-lg shadow-lg text-center">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-calculator text-green-600 text-2xl"></i>
                </div>
                <h3 class="text-lg font-semibold mb-3 text-primary">Financial Analysis</h3>
                <p class="text-secondary text-sm">ROI calculations and investment feasibility studies</p>
            </div>
            
            <div class="bg-white p-6 rounded-lg shadow-lg text-center">
                <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-balance-scale text-purple-600 text-2xl"></i>
                </div>
                <h3 class="text-lg font-semibold mb-3 text-primary">Risk Assessment</h3>
                <p class="text-secondary text-sm">Comprehensive risk evaluation and mitigation strategies</p>
            </div>
            
            <div class="bg-white p-6 rounded-lg shadow-lg text-center">
                <div class="w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-chart-pie text-orange-600 text-2xl"></i>
                </div>
                <h3 class="text-lg font-semibold mb-3 text-primary">Strategic Planning</h3>
                <p class="text-secondary text-sm">Development strategy and implementation roadmap</p>
            </div>
        </div>
    </div>
</section>

<!-- Key Benefits -->
<section class="py-20">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
           
                <span class="text-gray-600">Investment Analysis Visualization</span>
            </div>
            
            <div>
                <h2 class="text-3xl md:text-4xl font-bold text-primary mb-6">Strategic Investment Guidance</h2>
                <p class="text-secondary text-lg mb-8">
                    Make informed decisions with our expert analysis and market insights tailored to your investment goals.
                </p>
                
                <div class="space-y-6">
                    <div class="flex items-start">
                        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mr-4 flex-shrink-0">
                            <i class="fas fa-bullseye text-green-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-primary mb-2">Market Opportunity Identification</h3>
                            <p class="text-secondary">Identify high-potential investment opportunities in emerging markets.</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-4 flex-shrink-0">
                            <i class="fas fa-chart-line text-blue-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-primary mb-2">Financial Modeling</h3>
                            <p class="text-secondary">Detailed financial projections and return on investment analysis.</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mr-4 flex-shrink-0">
                            <i class="fas fa-shield-alt text-purple-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-primary mb-2">Due Diligence Support</h3>
                            <p class="text-secondary">Comprehensive property and legal due diligence assistance.</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center mr-4 flex-shrink-0">
                            <i class="fas fa-handshake text-orange-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-primary mb-2">Deal Structuring</h3>
                            <p class="text-secondary">Optimal deal structure recommendations for maximum returns.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Investment Types -->
<section class="py-20 bg-gray-100">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-primary mb-4">Investment Opportunities</h2>
            <p class="text-secondary text-lg">Diverse land and property investment options</p>
        </div>
        
        <div class="grid md:grid-cols-3 gap-8">
            <div class="bg-white p-8 rounded-lg shadow-lg hover:shadow-xl transition-all duration-300">
                <div class="text-center mb-6">
                    <i class="fas fa-home text-4xl text-accent mb-4"></i>
                    <h3 class="text-xl font-semibold text-primary">Residential Development</h3>
                </div>
                <ul class="space-y-2 text-secondary">
                    <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>Single-family homes</li>
                    <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>Condominium projects</li>
                    <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>Townhouse developments</li>
                    <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>Mixed-use residential</li>
                </ul>
            </div>
            
            <div class="bg-white p-8 rounded-lg shadow-lg hover:shadow-xl transition-all duration-300">
                <div class="text-center mb-6">
                    <i class="fas fa-building text-4xl text-accent mb-4"></i>
                    <h3 class="text-xl font-semibold text-primary">Commercial Properties</h3>
                </div>
                <ul class="space-y-2 text-secondary">
                    <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>Office buildings</li>
                    <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>Retail centers</li>
                    <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>Industrial facilities</li>
                    <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>Hospitality projects</li>
                </ul>
            </div>
            
            <div class="bg-white p-8 rounded-lg shadow-lg hover:shadow-xl transition-all duration-300">
                <div class="text-center mb-6">
                    <i class="fas fa-seedling text-4xl text-accent mb-4"></i>
                    <h3 class="text-xl font-semibold text-primary">Land Banking</h3>
                </div>
                <ul class="space-y-2 text-secondary">
                    <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>Agricultural land</li>
                    <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>Development sites</li>
                    <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>Future growth areas</li>
                    <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i>Strategic locations</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="bg-primary text-white py-20">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h2 class="text-3xl md:text-4xl font-bold mb-6">Ready to Invest Smartly?</h2>
        <p class="text-xl text-gray-300 mb-8">
            Get expert guidance to make informed land and property investment decisions that maximize your returns.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="?page=contact" class="bg-accent hover:bg-blue-600 text-white px-8 py-4 rounded-lg font-semibold text-lg transition">
                Request Investment Analysis
            </a>
            <a href="?page=submission-hub" class="border border-white hover:bg-white hover:text-primary text-white px-8 py-4 rounded-lg font-semibold text-lg transition">
                Explore Submission Hub
            </a>
        </div>
    </div>
</section>