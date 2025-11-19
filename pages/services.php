<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submission Hub - Zenith Property Consultancy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
        }
        
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        .flow-arrow {
            position: relative;
        }
        
        .flow-arrow::after {
            content: '→';
            position: absolute;
            right: -2rem;
            top: 50%;
            transform: translateY(-50%);
            font-size: 2rem;
            color: #3b82f6;
            font-weight: bold;
        }
        
        @media (max-width: 768px) {
            .flow-arrow::after {
                content: '↓';
                right: auto;
                bottom: -2rem;
                top: auto;
                left: 50%;
                transform: translateX(-50%);
            }
        }
    </style>
</head>
<body class="bg-gray-50">

    <!-- Hero Section -->
    <div class="gradient-bg text-white py-20 px-4">
        <div class="max-w-7xl mx-auto text-center">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-white/20 backdrop-blur-sm rounded-full mb-6">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <h1 class="text-4xl md:text-6xl font-bold mb-6">Submission Hub</h1>
            <div class="w-24 h-1 bg-white mx-auto mb-6"></div>
            <p class="text-2xl md:text-3xl font-semibold mb-4 text-blue-50">
                Get Your Plans Approved Easily. We Handle A to Z.
            </p>
            <p class="text-xl text-blue-100 max-w-3xl mx-auto">
                Streamline your regulatory submissions and approvals with our expert guidance through complex documentation and compliance requirements.
            </p>
        </div>
    </div>

    <!-- Submission Flow Process -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-16">
                <div class="inline-block px-4 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium mb-4">
                    Our Process
                </div>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Submission Flow Chart</h2>
                <p class="text-gray-600 text-lg max-w-2xl mx-auto">
                    A systematic approach from planning permission to final approval
                </p>
            </div>
            
            <div class="grid md:grid-cols-4 gap-8 md:gap-4 max-w-6xl mx-auto">
                <!-- Step 1: Planning Permission -->
                <div class="relative flow-arrow">
                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl p-8 h-full border-2 border-blue-200 hover:border-blue-400 transition-all">
                        <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-white font-bold text-2xl">1</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3 text-center">Planning Permission</h3>
                        <p class="text-sm text-gray-700 text-center mb-3">Kebenaran Merancang (KM)</p>
                        <div class="text-center">
                            <span class="inline-block px-3 py-1 bg-blue-600 text-white text-xs rounded-full font-medium">Initial Stage</span>
                        </div>
                    </div>
                </div>

                <!-- Step 2: Plan Submission -->
                <div class="relative flow-arrow">
                    <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-xl p-8 h-full border-2 border-green-200 hover:border-green-400 transition-all">
                        <div class="w-16 h-16 bg-green-600 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-white font-bold text-2xl">2</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3 text-center">Plans</h3>
                        <p class="text-sm text-gray-700 text-center mb-3">Building, Road & Drainage Plans</p>
                        <div class="text-center">
                            <span class="inline-block px-3 py-1 bg-green-600 text-white text-xs rounded-full font-medium">Technical Phase</span>
                        </div>
                    </div>
                </div>

                <!-- Step 3: OSC -->
                <div class="relative flow-arrow">
                    <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl p-8 h-full border-2 border-purple-200 hover:border-purple-400 transition-all">
                        <div class="w-16 h-16 bg-purple-600 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-white font-bold text-2xl">3</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3 text-center">OSC</h3>
                        <p class="text-sm text-gray-700 text-center mb-3">One Stop Centre Coordination</p>
                        <div class="text-center">
                            <span class="inline-block px-3 py-1 bg-purple-600 text-white text-xs rounded-full font-medium">Authority Review</span>
                        </div>
                    </div>
                </div>

                <!-- Step 4: Approval -->
                <div class="relative">
                    <div class="bg-gradient-to-br from-orange-50 to-orange-100 rounded-xl p-8 h-full border-2 border-orange-200 hover:border-orange-400 transition-all">
                        <div class="w-16 h-16 bg-orange-600 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3 text-center">Approval</h3>
                        <p class="text-sm text-gray-700 text-center mb-3">Final Approval & Documentation</p>
                        <div class="text-center">
                            <span class="inline-block px-3 py-1 bg-orange-600 text-white text-xs rounded-full font-medium">Completion</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services List -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-16">
                <div class="inline-block px-4 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium mb-4">
                    What We Offer
                </div>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Our Submission Services</h2>
                <p class="text-gray-600 text-lg max-w-2xl mx-auto">
                    Comprehensive regulatory and documentation services for your development projects
                </p>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Service 1 -->
                <div class="bg-white rounded-xl shadow-sm p-8 card-hover border border-gray-100">
                    <div class="w-16 h-16 bg-blue-100 rounded-lg flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Planning Permission</h3>
                    <p class="text-sm text-gray-500 mb-4">Kebenaran Merancang (KM)</p>
                    <p class="text-gray-600 mb-6">
                        Complete planning permission application and approval process for development projects, ensuring compliance with local authority requirements.
                    </p>
                    <a href="#contact" class="text-blue-600 hover:text-blue-700 font-semibold text-sm inline-flex items-center">
                        Learn More
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>

                <!-- Service 2 -->
                <div class="bg-white rounded-xl shadow-sm p-8 card-hover border border-gray-100">
                    <div class="w-16 h-16 bg-green-100 rounded-lg flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Building Plans</h3>
                    <p class="text-sm text-gray-500 mb-4">Pelan Bangunan</p>
                    <p class="text-gray-600 mb-6">
                        Professional preparation and submission of building plans, including architectural, structural, and MEP drawings for approval.
                    </p>
                    <a href="#contact" class="text-blue-600 hover:text-blue-700 font-semibold text-sm inline-flex items-center">
                        Learn More
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>

                <!-- Service 3 -->
                <div class="bg-white rounded-xl shadow-sm p-8 card-hover border border-gray-100">
                    <div class="w-16 h-16 bg-purple-100 rounded-lg flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Road & Drainage Plans</h3>
                    <p class="text-sm text-gray-500 mb-4">Pelan Jalan & Parit</p>
                    <p class="text-gray-600 mb-6">
                        Detailed road access and drainage system plans, coordinating with JKR and local authorities for infrastructure approval.
                    </p>
                    <a href="#contact" class="text-blue-600 hover:text-blue-700 font-semibold text-sm inline-flex items-center">
                        Learn More
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>

                <!-- Service 4 -->
                <div class="bg-white rounded-xl shadow-sm p-8 card-hover border border-gray-100">
                    <div class="w-16 h-16 bg-orange-100 rounded-lg flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Land Conversion</h3>
                    <p class="text-sm text-gray-500 mb-4">Tukar Syarat Tanah</p>
                    <p class="text-gray-600 mb-6">
                        Land conversion applications to change land use classification, enabling development on agricultural or other restricted land.
                    </p>
                    <a href="#contact" class="text-blue-600 hover:text-blue-700 font-semibold text-sm inline-flex items-center">
                        Learn More
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>

                <!-- Service 5 -->
                <div class="bg-white rounded-xl shadow-sm p-8 card-hover border border-gray-100">
                    <div class="w-16 h-16 bg-red-100 rounded-lg flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Land Subdivision</h3>
                    <p class="text-sm text-gray-500 mb-4">Pecah Lot</p>
                    <p class="text-gray-600 mb-6">
                        Professional handling of land subdivision applications, including surveying and documentation for creating separate land parcels.
                    </p>
                    <a href="#contact" class="text-blue-600 hover:text-blue-700 font-semibold text-sm inline-flex items-center">
                        Learn More
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>

                <!-- Service 6 -->
                <div class="bg-white rounded-xl shadow-sm p-8 card-hover border border-gray-100">
                    <div class="w-16 h-16 bg-indigo-100 rounded-lg flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Authority Coordination</h3>
                    <p class="text-sm text-gray-500 mb-4">Multi-Agency Liaison</p>
                    <p class="text-gray-600 mb-6">
                        Comprehensive coordination with all relevant authorities: Local Council (Majlis), Fire Department (BOMBA), IWK, TNB, and Alam Flora.
                    </p>
                    <a href="#contact" class="text-blue-600 hover:text-blue-700 font-semibold text-sm inline-flex items-center">
                        Learn More
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Authorities We Work With -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-16">
                <div class="inline-block px-4 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium mb-4">
                    Our Network
                </div>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Authorities We Coordinate With</h2>
                <p class="text-gray-600 text-lg">
                    Direct liaison with all major regulatory bodies
                </p>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6">
                <div class="bg-gray-50 rounded-lg p-6 text-center hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-2a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 01-1 1H4a1 1 0 110-2V4zm3 1h2v2H7V5zm2 4H7v2h2V9zm2-4h2v2h-2V5zm2 4h-2v2h2V9z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <h4 class="font-semibold text-gray-900 text-sm">Local Council</h4>
                    <p class="text-xs text-gray-500 mt-1">PBT/Majlis</p>
                </div>

                <div class="bg-gray-50 rounded-lg p-6 text-center hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M12.395 2.553a1 1 0 00-1.45-.385c-.345.23-.614.558-.822.88-.214.33-.403.713-.57 1.116-.334.804-.614 1.768-.84 2.734a31.365 31.365 0 00-.613 3.58 2.64 2.64 0 01-.945-1.067c-.328-.68-.398-1.534-.398-2.654A1 1 0 005.05 6.05 6.981 6.981 0 003 11a7 7 0 1011.95-4.95c-.592-.591-.98-.985-1.348-1.467-.363-.476-.724-1.063-1.207-2.03zM12.12 15.12A3 3 0 017 13s.879.5 2.5.5c0-1 .5-4 1.25-4.5.5 1 .786 1.293 1.371 1.879A2.99 2.99 0 0113 13a2.99 2.99 0 01-.879 2.121z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <h4 class="font-semibold text-gray-900 text-sm">Fire Department</h4>
                    <p class="text-xs text-gray-500 mt-1">BOMBA</p>
                </div>

                <div class="bg-gray-50 rounded-lg p-6 text-center hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5 2a1 1 0 011 1v1h1a1 1 0 010 2H6v1a1 1 0 01-2 0V6H3a1 1 0 010-2h1V3a1 1 0 011-1zm0 10a1 1 0 011 1v1h1a1 1 0 110 2H6v1a1 1 0 11-2 0v-1H3a1 1 0 110-2h1v-1a1 1 0 011-1zM12 2a1 1 0 01.967.744L14.146 7.2 17.5 9.134a1 1 0 010 1.732l-3.354 1.935-1.18 4.455a1 1 0 01-1.933 0L9.854 12.8 6.5 10.866a1 1 0 010-1.732l3.354-1.935 1.18-4.455A1 1 0 0112 2z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <h4 class="font-semibold text-gray-900 text-sm">Public Works</h4>
                    <p class="text-xs text-gray-500 mt-1">JKR</p>
                </div>

                <div class="bg-gray-50 rounded-lg p-6 text-center hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 bg-cyan-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6 text-cyan-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5 4a3 3 0 00-3 3v6a3 3 0 003 3h10a3 3 0 003-3V7a3 3 0 00-3-3H5zm-1 9v-1h5v2H5a1 1 0 01-1-1zm7 1h4a1 1 0 001-1v-1h-5v2zm0-4h5V8h-5v2zM9 8H4v2h5V8z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <h4 class="font-semibold text-gray-900 text-sm">Water Services</h4>
                    <p class="text-xs text-gray-500 mt-1">IWK</p>
                </div>

                <div class="bg-gray-50 rounded-lg p-6 text-center hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6 text-yellow-600" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M11 3a1 1 0 10-2 0v1a1 1 0 102 0V3zM15.657 5.757a1 1 0 00-1.414-1.414l-.707.707a1 1 0 001.414 1.414l.707-.707zM18 10a1 1 0 01-1 1h-1a1 1 0 110-2h1a1 1 0 011 1zM5.05 6.464A1 1 0 106.464 5.05l-.707-.707a1 1 0 00-1.414 1.414l.707.707zM5 10a1 1 0 01-1 1H3a1 1 0 110-2h1a1 1 0 011 1zM8 16v-1h4v1a2 2 0 11-4 0zM12 14c.015-.34.208-.646.477-.859a4 4 0 10-4.954 0c.27.213.462.519.476.859h4.002z"/>
                        </svg>
                    </div>
                    <h4 class="font-semibold text-gray-900 text-sm">Electricity</h4>
                    <p class="text-xs text-gray-500 mt-1">TNB</p>
                </div>

                <div class="bg-gray-50 rounded-lg p-6 text-center hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <h4 class="font-semibold text-gray-900 text-sm">Waste Management</h4>
                    <p class="text-xs text-gray-500 mt-1">Alam Flora</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section id="contact" class="gradient-bg text-white py-20">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold mb-6">Ready to Get Your Plans Approved?</h2>
                <p class="text-xl text-blue-100">
                    Let our experts handle your regulatory submissions while you focus on your development goals.
                </p>
            </div>
            
                <!-- Contact Form -->
                <div>
                    <h3 class="text-2xl font-bold mb-6">Send Us a Message</h3>
                    
                    <form method="POST" class="space-y-6">
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label class="block font-semibold mb-2">Name *</label>
                                <input type="text" name="name" required
                                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent text-gray-900">
                            </div>
                            <div>
                                <label class="block font-semibold mb-2">Email *</label>
                                <input type="email" name="email" required
                                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent text-gray-900">
                            </div>
                        </div>

                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label class="block font-semibold mb-2">Phone (Malaysia)</label>
                                <div class="flex">
                                    <span class="inline-flex items-center px-3 rounded-l-lg border border-gray-300 bg-gray-100 text-gray-600 text-sm">+60</span>
                                    <input type="tel"
                                           name="phone"
                                           id="phone"
                                           class="w-full border border-gray-300 rounded-r-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent text-gray-900"
                                           placeholder="1XXXXXXXX"
                                           pattern="[0-9]{8,11}"
                                           oninput="updateFullPhone()"
                                           required>
                                </div>
                                <input type="hidden" name="full_phone" id="full_phone">
                            </div>

                            <div>
                                <label class="block font-semibold mb-2">Project Type *</label>
                                <select name="project_type" required
                                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent text-gray-900">
                                    <option value="">Select Project Type</option>
                                    <option value="planning_permission">Planning Permission (KM)</option>
                                    <option value="building_plans">Building Plans</option>
                                    <option value="road_drainage">Road & Drainage Plans</option>
                                    <option value="land_conversion">Land Conversion</option>
                                    <option value="land_subdivision">Land Subdivision</option>
                                    <option value="authority_coordination">Authority Coordination</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block font-semibold mb-2">Location</label>
                            <input type="text" name="location"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent text-gray-900"
                                   placeholder="Project location">
                        </div>

                        <div>
                            <label class="block font-semibold mb-2">Message</label>
                            <textarea name="message" rows="5"
                                      class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent text-gray-900"
                                      placeholder="Tell us about your project..."></textarea>
                        </div>

                        <button type="submit" name="submit_inquiry"
                                class="bg-white text-blue-700 hover:bg-blue-50 px-8 py-3 rounded-lg font-semibold transition w-full md:w-auto">
                            Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <script>
    function updateFullPhone() {
        const input = document.getElementById('phone');
        const fullPhone = document.getElementById('full_phone');
        fullPhone.value = '+60' + input.value.replace(/^0+/, '');
    }
    </script>

</body>
</html>