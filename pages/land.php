<?php
$stmt = $db->query("SELECT * FROM services WHERE category = 'land_advisory' ORDER BY created_at");
$advisory_services = $stmt->fetchAll();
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
        
        .gradient-bg {
            background: linear-gradient(135deg, #0a2540 0%, #1e40af 100%);
        }
        
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        .lang-content {
            display: none;
        }
        
        .lang-content.active {
            display: block;
        }
    </style>
</head>
<body class="bg-gray-50">

    <div class="gradient-bg text-white py-20">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-white/20 backdrop-blur-sm rounded-full mb-6">
                    <i class="fas fa-map-marked-alt text-4xl"></i>
                </div>
                
                <div class="flex justify-center gap-3 mb-6">
                    <button onclick="switchLanguage('en')" id="btnEn" class="lang-btn px-6 py-2 bg-white text-blue-900 rounded-lg font-semibold transition hover:bg-blue-50">
                        English
                    </button>
                    <button onclick="switchLanguage('ms')" id="btnMs" class="lang-btn px-6 py-2 bg-white/20 text-white rounded-lg font-semibold transition hover:bg-white/30">
                        Bahasa Melayu
                    </button>
                </div>
                
                <div id="hero-en" class="lang-content active">
                    <h1 class="text-4xl md:text-6xl font-bold mb-6">Land & Investment Advisory</h1>
                    <div class="w-24 h-1 bg-yellow-400 mx-auto mb-6"></div>
                    <p class="text-2xl md:text-3xl font-semibold mb-4">Build Your Property Value.</p>
                    <p class="text-xl text-blue-100 max-w-3xl mx-auto">
                        Strategic investment guidance and feasibility analysis for land acquisition and property development opportunities.
                    </p>
                </div>
                
                <div id="hero-ms" class="lang-content">
                    <h1 class="text-4xl md:text-6xl font-bold mb-6">Khidmat Nasihat Tanah & Pelaburan</h1>
                    <div class="w-24 h-1 bg-yellow-400 mx-auto mb-6"></div>
                    <p class="text-2xl md:text-3xl font-semibold mb-4">Bina Nilai Hartanah Anda.</p>
                    <p class="text-xl text-blue-100 max-w-3xl mx-auto">
                        Panduan pelaburan strategik dan analisis kemungkinan untuk pemerolehan tanah dan peluang pembangunan hartanah.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div id="services-en" class="lang-content active">
                <div class="text-center mb-16">
                    <div class="inline-block px-4 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium mb-4">
                        Our Services
                    </div>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Our Advisory Services</h2>
                    <p class="text-gray-600 text-lg max-w-2xl mx-auto">
                        Expert analysis and strategic guidance for informed land investment decisions and development opportunities.
                    </p>
                </div>
            </div>
            
            <div id="services-ms" class="lang-content">
                <div class="text-center mb-16">
                    <div class="inline-block px-4 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium mb-4">
                        Perkhidmatan Kami
                    </div>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Perkhidmatan Nasihat Kami</h2>
                    <p class="text-gray-600 text-lg max-w-2xl mx-auto">
                        Analisis pakar dan panduan strategik untuk keputusan pelaburan tanah yang termaklum dan peluang pembangunan.
                    </p>
                </div>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-8 rounded-xl card-hover border-2 border-blue-200">
                    <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-chart-line text-white text-2xl"></i>
                    </div>
                    <div id="core1-en" class="lang-content active">
                        <h3 class="text-xl font-bold text-gray-900 mb-3 text-center">Land Investment Advisory</h3>
                        <p class="text-sm text-gray-700 text-center">Expert guidance on land acquisition and investment strategies</p>
                    </div>
                    <div id="core1-ms" class="lang-content">
                        <h3 class="text-xl font-bold text-gray-900 mb-3 text-center">Nasihat Pelaburan Tanah</h3>
                        <p class="text-sm text-gray-700 text-center">Panduan pakar dalam pemerolehan tanah dan strategi pelaburan</p>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-green-50 to-green-100 p-8 rounded-xl card-hover border-2 border-green-200">
                    <div class="w-16 h-16 bg-green-600 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-handshake text-white text-2xl"></i>
                    </div>
                    <div id="core2-en" class="lang-content active">
                        <h3 class="text-xl font-bold text-gray-900 mb-3 text-center">JV Development</h3>
                        <p class="text-sm text-gray-700 text-center">Joint venture structuring and partnership facilitation</p>
                    </div>
                    <div id="core2-ms" class="lang-content">
                        <h3 class="text-xl font-bold text-gray-900 mb-3 text-center">Pembangunan JV</h3>
                        <p class="text-sm text-gray-700 text-center">Penstrukturan usaha sama dan pemudahan perkongsian</p>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-purple-50 to-purple-100 p-8 rounded-xl card-hover border-2 border-purple-200">
                    <div class="w-16 h-16 bg-purple-600 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-search-location text-white text-2xl"></i>
                    </div>
                    <div id="core3-en" class="lang-content active">
                        <h3 class="text-xl font-bold text-gray-900 mb-3 text-center">Land Search for Development</h3>
                        <p class="text-sm text-gray-700 text-center">Identification and sourcing of suitable development land</p>
                    </div>
                    <div id="core3-ms" class="lang-content">
                        <h3 class="text-xl font-bold text-gray-900 mb-3 text-center">Carian Tanah untuk Pembangunan</h3>
                        <p class="text-sm text-gray-700 text-center">Pengenalpastian dan pencarian tanah yang sesuai untuk pembangunan</p>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-orange-50 to-orange-100 p-8 rounded-xl card-hover border-2 border-orange-200">
                    <div class="w-16 h-16 bg-orange-600 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-file-invoice-dollar text-white text-2xl"></i>
                    </div>
                    <div id="core4-en" class="lang-content active">
                        <h3 class="text-xl font-bold text-gray-900 mb-3 text-center">Feasibility & Profit Projection</h3>
                        <p class="text-sm text-gray-700 text-center">Comprehensive feasibility reports and financial projections</p>
                    </div>
                    <div id="core4-ms" class="lang-content">
                        <h3 class="text-xl font-bold text-gray-900 mb-3 text-center">Laporan Kebolehlaksanaan & Unjuran Untung</h3>
                        <p class="text-sm text-gray-700 text-center">Laporan kemungkinan menyeluruh dan unjuran kewangan</p>
                    </div>
                </div>
            </div>
            
            <?php if (!empty($advisory_services)): ?>
            <div class="mt-8">
                <div class="text-center mb-8">
                    <div id="additional-en" class="lang-content active">
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">Additional Services</h3>
                        <p class="text-gray-600">Specialized advisory services tailored to your needs</p>
                    </div>
                    <div id="additional-ms" class="lang-content">
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">Perkhidmatan Tambahan</h3>
                        <p class="text-gray-600">Perkhidmatan nasihat khusus yang disesuaikan dengan keperluan anda</p>
                    </div>
                </div>
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($advisory_services as $service): ?>
                <div class="bg-white p-8 rounded-xl shadow-md border border-gray-100 card-hover">
                    <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-<?php echo htmlspecialchars($service['icon']); ?> text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-4 text-gray-900 text-center"><?php echo htmlspecialchars($service['title']); ?></h3>
                    <p class="text-gray-600 text-center mb-6"><?php echo htmlspecialchars($service['description']); ?></p>
                    <div class="text-center">
                        <button class="text-blue-600 hover:text-blue-700 font-semibold transition-colors duration-300 inline-flex items-center">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div class="text-center py-16">
                <i class="fas fa-chart-line text-6xl text-gray-300 mb-6"></i>
                <div id="empty-en" class="lang-content active">
                    <h3 class="text-2xl font-semibold text-gray-600 mb-4">Advisory Services Coming Soon</h3>
                    <p class="text-gray-500 mb-8">We're preparing comprehensive land and investment advisory services.</p>
                    <a href="?page=contact" class="bg-blue-700 hover:bg-blue-800 text-white px-8 py-3 rounded-lg font-semibold transition inline-block">
                        Contact Us for Details
                    </a>
                </div>
                <div id="empty-ms" class="lang-content">
                    <h3 class="text-2xl font-semibold text-gray-600 mb-4">Perkhidmatan Nasihat Akan Datang</h3>
                    <p class="text-gray-500 mb-8">Kami sedang menyediakan perkhidmatan nasihat tanah dan pelaburan yang komprehensif.</p>
                    <a href="?page=contact" class="bg-blue-700 hover:bg-blue-800 text-white px-8 py-3 rounded-lg font-semibold transition inline-block">
                        Hubungi Kami untuk Maklumat Lanjut
                    </a>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4">
            <div id="process-en" class="lang-content active">
                <div class="text-center mb-16">
                    <div class="inline-block px-4 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium mb-4">
                        Our Process
                    </div>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Our Analysis Process</h2>
                    <p class="text-gray-600 text-lg">Comprehensive investment evaluation methodology</p>
                </div>
            </div>
            
            <div id="process-ms" class="lang-content">
                <div class="text-center mb-16">
                    <div class="inline-block px-4 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium mb-4">
                        Proses Kami
                    </div>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Proses Analisis Kami</h2>
                    <p class="text-gray-600 text-lg">Metodologi penilaian pelaburan yang komprehensif</p>
                </div>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="bg-white p-6 rounded-xl shadow-md card-hover border border-gray-100">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-search text-blue-600 text-2xl"></i>
                    </div>
                    <div id="step1-en" class="lang-content active">
                        <h3 class="text-lg font-semibold mb-3 text-gray-900 text-center">Market Research</h3>
                        <p class="text-gray-600 text-sm text-center">Comprehensive market analysis and trend evaluation</p>
                    </div>
                    <div id="step1-ms" class="lang-content">
                        <h3 class="text-lg font-semibold mb-3 text-gray-900 text-center">Kajian Pasaran</h3>
                        <p class="text-gray-600 text-sm text-center">Analisis pasaran menyeluruh dan penilaian trend</p>
                    </div>
                </div>
                
                <div class="bg-white p-6 rounded-xl shadow-md card-hover border border-gray-100">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-calculator text-green-600 text-2xl"></i>
                    </div>
                    <div id="step2-en" class="lang-content active">
                        <h3 class="text-lg font-semibold mb-3 text-gray-900 text-center">Financial Analysis</h3>
                        <p class="text-gray-600 text-sm text-center">ROI calculations and investment feasibility studies</p>
                    </div>
                    <div id="step2-ms" class="lang-content">
                        <h3 class="text-lg font-semibold mb-3 text-gray-900 text-center">Analisis Kewangan</h3>
                        <p class="text-gray-600 text-sm text-center">Pengiraan ROI dan kajian kemungkinan pelaburan</p>
                    </div>
                </div>
                
                <div class="bg-white p-6 rounded-xl shadow-md card-hover border border-gray-100">
                    <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-balance-scale text-purple-600 text-2xl"></i>
                    </div>
                    <div id="step3-en" class="lang-content active">
                        <h3 class="text-lg font-semibold mb-3 text-gray-900 text-center">Risk Assessment</h3>
                        <p class="text-gray-600 text-sm text-center">Comprehensive risk evaluation and mitigation strategies</p>
                    </div>
                    <div id="step3-ms" class="lang-content">
                        <h3 class="text-lg font-semibold mb-3 text-gray-900 text-center">Penilaian Risiko</h3>
                        <p class="text-gray-600 text-sm text-center">Penilaian risiko menyeluruh dan strategi mitigasi</p>
                    </div>
                </div>
                
                <div class="bg-white p-6 rounded-xl shadow-md card-hover border border-gray-100">
                    <div class="w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-chart-pie text-orange-600 text-2xl"></i>
                    </div>
                    <div id="step4-en" class="lang-content active">
                        <h3 class="text-lg font-semibold mb-3 text-gray-900 text-center">Strategic Planning</h3>
                        <p class="text-gray-600 text-sm text-center">Development strategy and implementation roadmap</p>
                    </div>
                    <div id="step4-ms" class="lang-content">
                        <h3 class="text-lg font-semibold mb-3 text-gray-900 text-center">Perancangan Strategik</h3>
                        <p class="text-gray-600 text-sm text-center">Strategi pembangunan dan peta pelaksanaan</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 h-96 rounded-2xl flex items-center justify-center p-8">
                    <div class="text-center">
                        <i class="fas fa-chart-line text-6xl text-blue-600 mb-4"></i>
                        <p class="text-gray-700 font-medium" id="visual-en">Investment Analysis Visualization</p>
                        <p class="text-gray-700 font-medium hidden" id="visual-ms">Visualisasi Analisis Pelaburan</p>
                    </div>
                </div>
                
                <div>
                    <div id="benefits-en" class="lang-content active">
                        <div class="inline-block px-4 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium mb-4">
                            Why Choose Us
                        </div>
                        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">Strategic Investment Guidance</h2>
                        <p class="text-gray-600 text-lg mb-8">
                            Make informed decisions with our expert analysis and market insights tailored to your investment goals.
                        </p>
                    </div>
                    
                    <div id="benefits-ms" class="lang-content">
                        <div class="inline-block px-4 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium mb-4">
                            Mengapa Pilih Kami
                        </div>
                        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">Panduan Pelaburan Strategik</h2>
                        <p class="text-gray-600 text-lg mb-8">
                            Buat keputusan termaklum dengan analisis pakar dan wawasan pasaran kami yang disesuaikan dengan matlamat pelaburan anda.
                        </p>
                    </div>
                    
                    <div class="space-y-6">
                        <div class="flex items-start">
                            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mr-4 flex-shrink-0">
                                <i class="fas fa-bullseye text-green-600 text-xl"></i>
                            </div>
                            <div>
                                <div id="benefit1-en" class="lang-content active">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Market Opportunity Identification</h3>
                                    <p class="text-gray-600">Identify high-potential investment opportunities in emerging markets.</p>
                                </div>
                                <div id="benefit1-ms" class="lang-content">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Pengenalpastian Peluang Pasaran</h3>
                                    <p class="text-gray-600">Kenal pasti peluang pelaburan berpotensi tinggi dalam pasaran baru muncul.</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-4 flex-shrink-0">
                                <i class="fas fa-chart-line text-blue-600 text-xl"></i>
                            </div>
                            <div>
                                <div id="benefit2-en" class="lang-content active">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Financial Modeling</h3>
                                    <p class="text-gray-600">Detailed financial projections and return on investment analysis.</p>
                                </div>
                                <div id="benefit2-ms" class="lang-content">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Pemodelan Kewangan</h3>
                                    <p class="text-gray-600">Unjuran kewangan terperinci dan analisis pulangan pelaburan.</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mr-4 flex-shrink-0">
                                <i class="fas fa-shield-alt text-purple-600 text-xl"></i>
                            </div>
                            <div>
                                <div id="benefit3-en" class="lang-content active">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Due Diligence Support</h3>
                                    <p class="text-gray-600">Comprehensive property and legal due diligence assistance.</p>
                                </div>
                                <div id="benefit3-ms" class="lang-content">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Sokongan Usaha Wajar</h3>
                                    <p class="text-gray-600">Bantuan usaha wajar hartanah dan undang-undang yang komprehensif.</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center mr-4 flex-shrink-0">
                                <i class="fas fa-handshake text-orange-600 text-xl"></i>
                            </div>
                            <div>
                                <div id="benefit4-en" class="lang-content active">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Deal Structuring</h3>
                                    <p class="text-gray-600">Optimal deal structure recommendations for maximum returns.</p>
                                </div>
                                <div id="benefit4-ms" class="lang-content">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Penstrukturan Perjanjian</h3>
                                    <p class="text-gray-600">Cadangan struktur perjanjian optimum untuk pulangan maksimum.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4">
            <div id="types-en" class="lang-content active">
                <div class="text-center mb-16">
                    <div class="inline-block px-4 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium mb-4">
                        Investment Options
                    </div>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Investment Opportunities</h2>
                    <p class="text-gray-600 text-lg">Diverse land and property investment options</p>
                </div>
            </div>
            <div id="types-ms" class="lang-content">
                <div class="text-center mb-16">
                    <div class="inline-block px-4 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium mb-4">
                        Pilihan Pelaburan
                    </div>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Peluang Pelaburan</h2>
                    <p class="text-gray-600 text-lg">Pelbagai pilihan pelaburan tanah dan hartanah</p>
                </div>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-xl shadow-md card-hover border border-gray-100">
                    <div class="text-center mb-6">
                        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-home text-blue-600 text-2xl"></i>
                        </div>
                        <div id="type1-en" class="lang-content active">
                            <h3 class="text-xl font-semibold text-gray-900 mb-4">Residential Development</h3>
                        </div>
                        <div id="type1-ms" class="lang-content">
                            <h3 class="text-xl font-semibold text-gray-900 mb-4">Pembangunan Kediaman</h3>
                        </div>
                    </div>
                    <ul class="space-y-3">
                        <li class="flex items-center text-gray-600">
                            <i class="fas fa-check-circle text-green-500 mr-3"></i>
                            <span id="type1-1-en" class="lang-content active">Single-family homes</span>
                            <span id="type1-1-ms" class="lang-content">Rumah keluarga tunggal</span>
                        </li>
                        <li class="flex items-center text-gray-600">
                            <i class="fas fa-check-circle text-green-500 mr-3"></i>
                            <span id="type1-2-en" class="lang-content active">Condominium projects</span>
                            <span id="type1-2-ms" class="lang-content">Projek kondominium</span>
                        </li>
                        <li class="flex items-center text-gray-600">
                            <i class="fas fa-check-circle text-green-500 mr-3"></i>
                            <span id="type1-3-en" class="lang-content active">Townhouse developments</span>
                            <span id="type1-3-ms" class="lang-content">Pembangunan rumah bandar</span>
                        </li>
                        <li class="flex items-center text-gray-600">
                            <i class="fas fa-check-circle text-green-500 mr-3"></i>
                            <span id="type1-4-en" class="lang-content active">Mixed-use residential</span>
                            <span id="type1-4-ms" class="lang-content">Kediaman guna campur</span>
                        </li>
                    </ul>
                </div>
                
                <div class="bg-white p-8 rounded-xl shadow-md card-hover border border-gray-100">
                    <div class="text-center mb-6">
                        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-building text-green-600 text-2xl"></i>
                        </div>
                        <div id="type2-en" class="lang-content active">
                            <h3 class="text-xl font-semibold text-gray-900 mb-4">Commercial Properties</h3>
                        </div>
                        <div id="type2-ms" class="lang-content">
                            <h3 class="text-xl font-semibold text-gray-900 mb-4">Hartanah Komersial</h3>
                        </div>
                    </div>
                    <ul class="space-y-3">
                        <li class="flex items-center text-gray-600">
                            <i class="fas fa-check-circle text-green-500 mr-3"></i>
                            <span id="type2-1-en" class="lang-content active">Office buildings</span>
                            <span id="type2-1-ms" class="lang-content">Bangunan pejabat</span>
                        </li>
                        <li class="flex items-center text-gray-600">
                            <i class="fas fa-check-circle text-green-500 mr-3"></i>
                            <span id="type2-2-en" class="lang-content active">Retail centers</span>
                            <span id="type2-2-ms" class="lang-content">Pusat runcit</span>
                        </li>
                        <li class="flex items-center text-gray-600">
                            <i class="fas fa-check-circle text-green-500 mr-3"></i>
                            <span id="type2-3-en" class="lang-content active">Industrial facilities</span>
                            <span id="type2-3-ms" class="lang-content">Kemudahan perindustrian</span>
                        </li>
                        <li class="flex items-center text-gray-600">
                            <i class="fas fa-check-circle text-green-500 mr-3"></i>
                            <span id="type2-4-en" class="lang-content active">Hospitality projects</span>
                            <span id="type2-4-ms" class="lang-content">Projek hospitaliti</span>
                        </li>
                    </ul>
                </div>
                
                <div class="bg-white p-8 rounded-xl shadow-md card-hover border border-gray-100">
                    <div class="text-center mb-6">
                        <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-gas-pump text-purple-600 text-2xl"></i>
                        </div>
                        <div id="type3-en" class="lang-content active">
                            <h3 class="text-xl font-semibold text-gray-900 mb-4">Petrol Station Investment</h3>
                        </div>
                        <div id="type3-ms" class="lang-content">
                            <h3 class="text-xl font-semibold text-gray-900 mb-4">Pelaburan Stesen Minyak</h3>
                        </div>
                    </div>
                    <ul class="space-y-3">
                        <li class="flex items-center text-gray-600">
                            <i class="fas fa-check-circle text-green-500 mr-3"></i>
                            <span id="type3-1-en" class="lang-content active">Highway corridor sites</span>
                            <span id="type3-1-ms" class="lang-content">Tapak koridor lebuh raya</span>
                        </li>
                        <li class="flex items-center text-gray-600">
                            <i class="fas fa-check-circle text-green-500 mr-3"></i>
                            <span id="type3-2-en" class="lang-content active">Rural development opportunities</span>
                            <span id="type3-2-ms" class="lang-content">Peluang pembangunan luar bandar</span>
                        </li>
                        <li class="flex items-center text-gray-600">
                            <i class="fas fa-check-circle text-green-500 mr-3"></i>
                            <span id="type3-3-en" class="lang-content active">CODO & DODO models</span>
                            <span id="type3-3-ms" class="lang-content">Model CODO & DODO</span>
                        </li>
                        <li class="flex items-center text-gray-600">
                            <i class="fas fa-check-circle text-green-500 mr-3"></i>
                            <span id="type3-4-en" class="lang-content active">High-traffic strategic locations</span>
                            <span id="type3-4-ms" class="lang-content">Lokasi strategik trafik tinggi</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="gradient-bg text-white py-20">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <div id="cta-en" class="lang-content active">
                <h2 class="text-3xl md:text-4xl font-bold mb-6">Want to JV or Sell Your Land?</h2>
                <p class="text-xl text-blue-100 mb-8">
                    Get expert guidance to make informed land and property investment decisions that maximize your returns.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="?page=contact" class="bg-white text-blue-900 hover:bg-blue-50 px-8 py-4 rounded-lg font-semibold text-lg transition inline-block">
                        Contact Us for JV or Land Sale
                    </a>
                </div>
            </div>
            
            <div id="cta-ms" class="lang-content">
                <h2 class="text-3xl md:text-4xl font-bold mb-6">Ingin JV atau Jual Tanah?</h2>
                <p class="text-xl text-blue-100 mb-8">
                    Dapatkan panduan pakar untuk membuat keputusan pelaburan tanah dan hartanah yang termaklum bagi memaksimumkan pulangan anda.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="?page=contact" class="bg-white text-blue-900 hover:bg-blue-50 px-8 py-4 rounded-lg font-semibold text-lg transition inline-block">
                        Hubungi Kami untuk JV atau Jual Tanah
                    </a>
                </div>
            </div>
        </div>
    </section>

    <script>
        let currentLang = 'en';

        function switchLanguage(lang) {
            currentLang = lang;
            
            document.querySelectorAll('.lang-content').forEach(el => {
                el.classList.remove('active');
            });
            
            if (lang === 'en') {
                document.querySelectorAll('[id$="-en"]').forEach(el => {
                    el.classList.add('active');
                });
                document.getElementById('visual-en').classList.remove('hidden');
                document.getElementById('visual-ms').classList.add('hidden');
                
                document.getElementById('btnEn').classList.remove('bg-white/20', 'text-white');
                document.getElementById('btnEn').classList.add('bg-white', 'text-blue-900');
                document.getElementById('btnMs').classList.remove('bg-white', 'text-blue-900');
                document.getElementById('btnMs').classList.add('bg-white/20', 'text-white');
            } else {
                document.querySelectorAll('[id$="-ms"]').forEach(el => {
                    el.classList.add('active');
                });
                document.getElementById('visual-en').classList.add('hidden');
                document.getElementById('visual-ms').classList.remove('hidden');
                
                document.getElementById('btnMs').classList.remove('bg-white/20', 'text-white');
                document.getElementById('btnMs').classList.add('bg-white', 'text-blue-900');
                document.getElementById('btnEn').classList.remove('bg-white', 'text-blue-900');
                document.getElementById('btnEn').classList.add('bg-white/20', 'text-white');
            }
        }
    </script>

</body>
</html>