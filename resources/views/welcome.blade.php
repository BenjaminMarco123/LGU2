<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QC Legislative Tracking System - Quezon City Government</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        qcred: '#E30613',
                        qcblue: '#0038A8',
                        qcyellow: '#F9E300',
                        qclight: '#F5F7FA',
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
      .hero-pattern {
            background: linear-gradient(rgba(0, 56, 168, 0.8), rgba(227, 6, 19, 0.8)),
                        url('{{ asset("images/qc.jpg") }}') no-repeat center center;
            background-size: cover;
            background-attachment: fixed; /* optional: parallax effect */
            position: relative;
        }


        .qc-logo {
            background: url('{{ asset("images/qclogo.png") }}') no-repeat center center;
            background-size: contain;
            width: 200px;  
            height: 200px; 
        }
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }
        .status-approved {
            background-color: #10B981;
            color: white;
        }
        .status-pending {
            background-color: #F59E0B;
            color: white;
        }
        .status-progress {
            background-color: #3B82F6;
            color: white;
        }
        .qc-watermark {
            position: absolute;
            bottom: 20px;
            right: 20px;
            opacity: 0.1;
            font-size: 120px;
            font-weight: bold;
            color: white;
            pointer-events: none;
        }
        @media (max-width: 768px) {
            .qc-watermark {
                font-size: 60px;
                bottom: 10px;
                right: 10px;
            }
        }
    </style>
</head>
<body class="bg-qclight">
    <!-- Top Announcement Bar -->
    <div class="bg-qcblue text-white text-center py-2 text-sm">
        <div class="container mx-auto">
            <p><i class="fas fa-info-circle mr-2"></i>Welcome to the Quezon City Legislative Tracking System</p>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="bg-white shadow-md">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <div class="qc-logo w-10 h-10 rounded-lg flex items-center justify-center mr-3">
                        <span class="text-white font-bold text-lg"></span>
                    </div>
                    <div>
                        <h1 class="font-bold text-xl">Quezon City Government</h1>
                        <p class="text-xs text-gray-600">Legislative Tracking System</p>
                    </div>
                </div>
                
                <div class="hidden md:flex space-x-8">
                    <a href="#" class="text-qcblue font-medium hover:text-qcred">Home</a>
                    <a href="#" class="text-gray-600 hover:text-qcblue">Ordinances</a>
                    <a href="#" class="text-gray-600 hover:text-qcblue">Resolutions</a>
                    <a href="#" class="text-gray-600 hover:text-qcblue">About</a>
                    <a href="#" class="text-gray-600 hover:text-qcblue">Contact</a>
                </div>
                
                <div>
                    <a href="{{ route('login') }}">
                        <button class="bg-qcblue text-white px-4 py-2 rounded-md hover:bg-qcred transition">
                            <i class="fas fa-user mr-2"></i>Login
                        </button>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
  <section class="hero-pattern text-white relative flex items-center justify-center h-screen">
    <div class="container mx-auto px-4 text-center relative z-10">
        <div class="qc-watermark">QC</div>
        <h1 class="text-4xl md:text-5xl font-bold mb-6">Track Ordinances & Resolutions</h1>
        <p class="text-xl mb-10 max-w-3xl mx-auto">
            Transparent governance for the people of Quezon City. Search, track, and stay informed about legislative measures.
        </p>
        
        <div class="flex flex-col md:flex-row justify-center space-y-4 md:space-y-0 md:space-x-4">
            <div class="relative w-full md:w-96">
                <input type="text" placeholder="Search ordinances, resolutions..." 
                       class="w-full py-4 px-6 rounded-lg text-gray-800 focus:outline-none focus:ring-2 focus:ring-qcyellow">
                <button class="absolute right-2 top-2 bg-qcblue p-2 rounded-md hover:bg-qcred">
                    <i class="fas fa-search"></i>
                </button>
            </div>
            <button class="bg-qcyellow text-qcblue font-bold px-6 py-4 rounded-lg hover:bg-yellow-400 transition">
                <i class="fas fa-filter mr-2"></i>Advanced Search
            </button>
        </div>
    </div>
</section>


    <!-- Stats Section -->
    <section class="bg-white py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
                <div class="p-6">
                    <div class="text-4xl font-bold text-qcblue mb-2">1,240</div>
                    <p class="text-gray-600">Ordinances Passed</p>
                </div>
                <div class="p-6">
                    <div class="text-4xl font-bold text-qcred mb-2">3,572</div>
                    <p class="text-gray-600">Resolutions Enacted</p>
                </div>
                <div class="p-6">
                    <div class="text-4xl font-bold text-qcblue mb-2">98%</div>
                    <p class="text-gray-600">Public Satisfaction</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-16 bg-qclight">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12 text-qcblue">How It Works</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="feature-card bg-white p-8 rounded-lg shadow-md text-center transition duration-300">
                    <div class="bg-qcblue text-white w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-search text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-4">Search Measures</h3>
                    <p class="text-gray-600">Find ordinances and resolutions by keyword, number, or category.</p>
                </div>
                
                <div class="feature-card bg-white p-8 rounded-lg shadow-md text-center transition duration-300">
                    <div class="bg-qcred text-white w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-chart-line text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-4">Track Progress</h3>
                    <p class="text-gray-600">Follow the legislative process from introduction to implementation.</p>
                </div>
                
                <div class="feature-card bg-white p-8 rounded-lg shadow-md text-center transition duration-300">
                    <div class="bg-qcblue text-white w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-bell text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-4">Get Notified</h3>
                    <p class="text-gray-600">Receive updates on measures you're interested in.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Recent Measures Section -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12 text-qcblue">Recent Legislative Measures</h2>
            
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white rounded-lg overflow-hidden">
                    <thead class="bg-qcblue text-white">
                        <tr>
                            <th class="py-3 px-4 text-left">Measure #</th>
                            <th class="py-3 px-4 text-left">Title</th>
                            <th class="py-3 px-4 text-left">Status</th>
                            <th class="py-3 px-4 text-left">Date</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-700">
                        <tr class="border-b hover:bg-gray-50">
                            <td class="py-3 px-4">Ord. No. SP-3125</td>
                            <td class="py-3 px-4">Green Building Ordinance of Quezon City</td>
                            <td class="py-3 px-4"><span class="status-approved py-1 px-2 rounded-full text-xs">Approved</span></td>
                            <td class="py-3 px-4">Oct 15, 2023</td>
                        </tr>
                        <tr class="border-b hover:bg-gray-50">
                            <td class="py-3 px-4">Res. No. 8271</td>
                            <td class="py-3 px-4">Commendation for Outstanding Barangay Health Workers</td>
                            <td class="py-3 px-4"><span class="status-progress py-1 px-2 rounded-full text-xs">In Progress</span></td>
                            <td class="py-3 px-4">Oct 10, 2023</td>
                        </tr>
                        <tr class="border-b hover:bg-gray-50">
                            <td class="py-3 px-4">Ord. No. SP-3120</td>
                            <td class="py-3 px-4">Amending the Quezon City Revenue Code</td>
                            <td class="py-3 px-4"><span class="status-approved py-1 px-2 rounded-full text-xs">Approved</span></td>
                            <td class="py-3 px-4">Oct 5, 2023</td>
                        </tr>
                        <tr class="border-b hover:bg-gray-50">
                            <td class="py-3 px-4">Res. No. 8255</td>
                            <td class="py-3 px-4">Requesting Funding for Drainage Improvement Project</td>
                            <td class="py-3 px-4"><span class="status-pending py-1 px-2 rounded-full text-xs">Pending</span></td>
                            <td class="py-3 px-4">Sep 28, 2023</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <div class="text-center mt-8">
                <button class="bg-qcblue text-white px-6 py-3 rounded-md hover:bg-qcred transition">
                    View All Measures
                </button>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="py-16 bg-qclight">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12 text-qcblue">Our Services</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <div class="flex items-start">
                        <div class="bg-qcblue text-white p-3 rounded-lg mr-4">
                            <i class="fas fa-file-alt text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold mb-2">Document Access</h3>
                            <p class="text-gray-600">Access complete digital copies of all ordinances and resolutions passed by the Quezon City Council.</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <div class="flex items-start">
                        <div class="bg-qcred text-white p-3 rounded-lg mr-4">
                            <i class="fas fa-bell text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold mb-2">Notification System</h3>
                            <p class="text-gray-600">Get notified when measures you're interested in are updated or when new related measures are introduced.</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <div class="flex items-start">
                        <div class="bg-qcblue text-white p-3 rounded-lg mr-4">
                            <i class="fas fa-chart-pie text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold mb-2">Analytics & Reports</h3>
                            <p class="text-gray-600">View statistics and generate reports on legislative activities and trends in Quezon City.</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <div class="flex items-start">
                        <div class="bg-qcred text-white p-3 rounded-lg mr-4">
                            <i class="fas fa-user-shield text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold mb-2">Public Participation</h3>
                            <p class="text-gray-600">Submit comments and feedback on proposed measures directly to the city council.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-qcblue text-white pt-12 pb-8">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-lg font-semibold mb-4">Quezon City Government</h3>
                    <p class="text-sm text-gray-300">Transparent. Accountable. Service-Oriented.</p>
                </div>
                
                <div>
                    <h3 class="text-lg font-semibold mb-4">Quick Links</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-300 hover:text-white text-sm">Home</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white text-sm">Ordinances</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white text-sm">Resolutions</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white text-sm">About Us</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="text-lg font-semibold mb-4">Contact Us</h3>
                    <ul class="space-y-2">
                        <li class="text-gray-300 text-sm"><i class="fas fa-phone mr-2"></i>(02) 8988-4242</li>
                        <li class="text-gray-300 text-sm"><i class="fas fa-envelope mr-2"></i>legislative@quezoncity.gov.ph</li>
                        <li class="text-gray-300 text-sm"><i class="fas fa-map-marker-alt mr-2"></i>City Hall, Quezon City</li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="text-lg font-semibold mb-4">Follow Us</h3>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-300 hover:text-white"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-gray-300 hover:text-white"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-gray-300 hover:text-white"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-gray-300 hover:text-white"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-sm text-gray-300">
                <p>© 2023 Quezon City Government. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>