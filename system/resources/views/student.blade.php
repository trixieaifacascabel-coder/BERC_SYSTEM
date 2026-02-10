<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BSU Student Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    
    <!-- Header Navigation -->
    <header class="bg-red-700 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 py-3">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <img src="https://via.placeholder.com/50" alt="BSU Logo" class="h-12 w-12 bg-white rounded-full p-1">
                    <div>
                        <h1 class="text-xl font-bold">Batangas State University</h1>
                        <p class="text-sm text-red-100">The National Engineering University</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <button class="bg-red-600 hover:bg-red-800 px-4 py-2 rounded">Google Accounts</button>
                    <button class="bg-red-600 hover:bg-red-800 px-4 py-2 rounded">Sign out</button>
                </div>
            </div>
        </div>
    </header>

    <!-- Student Info Banner -->
    <div class="bg-gradient-to-r from-red-600 to-red-800 text-white">
        <div class="max-w-7xl mx-auto px-4 py-6">
            <div class="flex items-start space-x-6">
                <!-- Student Photo -->
                <div class="bg-white p-2 rounded-lg shadow-lg">
                    <img src="https://via.placeholder.com/120x150" alt="Student Photo" class="w-32 h-40 object-cover">
                </div>
                
                <!-- Student Details -->
                <div class="flex-1">
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <p class="text-red-200">SR-CODE:</p>
                            <p class="font-bold text-lg">XX-XXXXX-X</p>
                        </div>
                        <div>
                            <p class="text-red-200">STUDENT ID:</p>
                            <p class="font-bold text-lg">XXXXXXXXXX-XXXX XXXX</p>
                        </div>
                        <div class="col-span-2">
                            <p class="text-red-200">NAME:</p>
                            <p class="font-bold text-2xl">LASTNAME, FIRSTNAME MIDDLENAME</p>
                        </div>
                        <div>
                            <p class="text-red-200">PROGRAM:</p>
                            <p class="font-semibold">Bachelor of Science in Computer Science</p>
                        </div>
                        <div>
                            <p class="text-red-200">YEAR LEVEL:</p>
                            <p class="font-semibold">4th Year</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 py-8">
        
        <!-- Welcome Section -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <div class="flex items-start space-x-4">
                <div class="bg-red-100 p-3 rounded-full">
                    <svg class="w-6 h-6 text-red-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-800 mb-2">Hi Student!</h2>
                    <p class="text-gray-600">Welcome to the Student Portal. All information that you will see on this portal were based on the official BSU Student Information System (SIS) data and some may not be visible if your account is still in pending status. Please go to the Registrar's Office to activate your account if you still cannot access the web portal.</p>
                </div>
            </div>
        </div>

        <!-- Emergency Guide Banner -->
        <div class="bg-yellow-50 border-l-4 border-yellow-400 rounded-lg shadow-md p-6 mb-6 flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <div class="bg-red-600 p-3 rounded-lg">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-800">Multi-Hazard Emergency Preparedness Guide</h3>
                    <p class="text-sm text-gray-600">Stay informed and prepared for emergencies</p>
                </div>
            </div>
            <span class="bg-yellow-500 text-yellow-900 px-3 py-1 rounded-full text-xs font-bold">NEW</span>
        </div>

        <!-- BSU Campus Image -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden mb-6">
            <img src="https://via.placeholder.com/1200x300/dc2626/ffffff?text=BATANGAS+STATE+UNIVERSITY" alt="BSU Campus" class="w-full h-48 object-cover">
        </div>

        <!-- Quick Access Section -->
        <div class="mb-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-2xl font-bold text-gray-800">Quick Access</h2>
                <button class="text-red-600 hover:text-red-800 font-semibold flex items-center space-x-1">
                    <span>View All</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Services Grid -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                <span class="bg-red-600 text-white px-3 py-1 rounded mr-3">OFFICIAL DOCUMENTS</span>
                <span class="text-sm text-gray-500">FOR SY 2024-2025</span>
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Certificate of Registration -->
                <button class="flex items-center space-x-3 p-4 border-2 border-gray-200 rounded-lg hover:border-red-600 hover:bg-red-50 transition">
                    <div class="bg-green-100 p-2 rounded">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <div class="text-left">
                        <p class="font-semibold text-gray-800">Certificate of Registration (COR)</p>
                        <p class="text-xs text-gray-500">Download</p>
                    </div>
                </button>

                <!-- Grade Report -->
                <button class="flex items-center space-x-3 p-4 border-2 border-gray-200 rounded-lg hover:border-red-600 hover:bg-red-50 transition">
                    <div class="bg-green-100 p-2 rounded">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <div class="text-left">
                        <p class="font-semibold text-gray-800">View Report (1)</p>
                        <p class="text-xs text-gray-500">Academic Records</p>
                    </div>
                </button>

                <!-- Evaluation -->
                <button class="flex items-center space-x-3 p-4 border-2 border-gray-200 rounded-lg hover:border-red-600 hover:bg-red-50 transition">
                    <div class="bg-green-100 p-2 rounded">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                        </svg>
                    </div>
                    <div class="text-left">
                        <p class="font-semibold text-gray-800">Evaluation</p>
                        <p class="text-xs text-gray-500">Check Status</p>
                    </div>
                </button>

                <!-- All Grades -->
                <button class="flex items-center space-x-3 p-4 border-2 border-gray-200 rounded-lg hover:border-red-600 hover:bg-red-50 transition">
                    <div class="bg-green-100 p-2 rounded">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <div class="text-left">
                        <p class="font-semibold text-gray-800">All Grades</p>
                        <p class="text-xs text-gray-500">View All Records</p>
                    </div>
                </button>

                <!-- Schedule of Classes -->
                <button class="flex items-center space-x-3 p-4 border-2 border-gray-200 rounded-lg hover:border-red-600 hover:bg-red-50 transition">
                    <div class="bg-green-100 p-2 rounded">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <div class="text-left">
                        <p class="font-semibold text-gray-800">Schedule of Classes</p>
                        <p class="text-xs text-gray-500">View Schedule</p>
                    </div>
                </button>

                <!-- Accountabilities -->
                <button class="flex items-center space-x-3 p-4 border-2 border-gray-200 rounded-lg hover:border-red-600 hover:bg-red-50 transition">
                    <div class="bg-green-100 p-2 rounded">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    </div>
                    <div class="text-left">
                        <p class="font-semibold text-gray-800">Accountabilities</p>
                        <p class="text-xs text-gray-500">View Details</p>
                    </div>
                </button>

                <!-- ABET Programs -->
                <button class="flex items-center space-x-3 p-4 border-2 border-gray-200 rounded-lg hover:border-red-600 hover:bg-red-50 transition">
                    <div class="bg-green-100 p-2 rounded">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                    <div class="text-left">
                        <p class="font-semibold text-gray-800">Graduates</p>
                        <p class="text-xs text-gray-500">Information</p>
                    </div>
                </button>

                <!-- Year of Graduation -->
                <button class="flex items-center space-x-3 p-4 border-2 border-gray-200 rounded-lg hover:border-red-600 hover:bg-red-50 transition">
                    <div class="bg-green-100 p-2 rounded">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path>
                        </svg>
                    </div>
                    <div class="text-left">
                        <p class="font-semibold text-gray-800">Year of Graduation</p>
                        <p class="text-xs text-gray-500">View Details</p>
                    </div>
                </button>

                <!-- View All Offices -->
                <button class="flex items-center space-x-3 p-4 border-2 border-gray-200 rounded-lg hover:border-red-600 hover:bg-red-50 transition">
                    <div class="bg-green-100 p-2 rounded">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    </div>
                    <div class="text-left">
                        <p class="font-semibold text-gray-800">View All Offices</p>
                        <p class="text-xs text-gray-500">Contact Directory</p>
                    </div>
                </button>
            </div>
        </div>

        <!-- Resources Section -->
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Resources</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                
                <!-- Student Handbook -->
                <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
                    <div class="flex items-start space-x-3 mb-3">
                        <div class="bg-yellow-100 p-2 rounded">
                            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="font-bold text-gray-800">Student Handbook</h3>
                            <p class="text-sm text-gray-500">Essential guidelines and policies</p>
                        </div>
                    </div>
                    <button class="text-red-600 hover:text-red-800 text-sm font-semibold">View Handbook →</button>
                </div>

                <!-- Student Budget and Timetable -->
                <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
                    <div class="flex items-start space-x-3 mb-3">
                        <div class="bg-blue-100 p-2 rounded">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="font-bold text-gray-800">Student Budget and Timetable</h3>
                            <p class="text-sm text-gray-500">Financial tracking and scheduling</p>
                        </div>
                    </div>
                    <button class="text-red-600 hover:text-red-800 text-sm font-semibold">Access Tool →</button>
                </div>

                <!-- Academic Calendar -->
                <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
                    <div class="flex items-start space-x-3 mb-3">
                        <div class="bg-green-100 p-2 rounded">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="font-bold text-gray-800">Accounting of Spe-eval App</h3>
                            <p class="text-sm text-gray-500">Special evaluation process</p>
                        </div>
                    </div>
                    <span class="inline-block bg-red-100 text-red-800 px-2 py-1 rounded text-xs font-semibold">Important</span>
                </div>

                <!-- Residence to Complete -->
                <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
                    <div class="flex items-start space-x-3 mb-3">
                        <div class="bg-purple-100 p-2 rounded">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="font-bold text-gray-800">Residence to Complete</h3>
                            <p class="text-sm text-gray-500">Completion requirements</p>
                        </div>
                    </div>
                    <button class="text-red-600 hover:text-red-800 text-sm font-semibold">View Details →</button>
                </div>

                <!-- Evaluation for Special Cases -->
                <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
                    <div class="flex items-start space-x-3 mb-3">
                        <div class="bg-orange-100 p-2 rounded">
                            <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="font-bold text-gray-800">Evaluation for Special Cases</h3>
                            <p class="text-sm text-gray-500">Special evaluation requests</p>
                        </div>
                    </div>
                    <span class="inline-block bg-orange-100 text-orange-800 px-2 py-1 rounded text-xs font-semibold">New</span>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Recent Activity</h2>
            <div class="space-y-3">
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div class="flex items-center space-x-3">
                        <div class="bg-green-100 p-2 rounded">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800">Online Access Student (OAS)</p>
                            <p class="text-sm text-gray-500">Last accessed: 2 hours ago</p>
                        </div>
                    </div>
                </div>
                
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div class="flex items-center space-x-3">
                        <div class="bg-blue-100 p-2 rounded">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800">Accreditation Status and Outcomes Chart</p>
                            <p class="text-sm text-gray-500">Viewed yesterday</p>
                        </div>
                    </div>
                    <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs font-semibold">Public</span>
                </div>
            </div>
        </div>

    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-12 py-8">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid md:grid-cols-3 gap-8">
                <div>
                    <h3 class="font-bold mb-3">About BSU</h3>
                    <p class="text-gray-400 text-sm">Batangas State University - The National Engineering University</p>
                </div>
                <div>
                    <h3 class="font-bold mb-3">Quick Links</h3>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#" class="hover:text-white">Home</a></li>
                        <li><a href="#" class="hover:text-white">Academics</a></li>
                        <li><a href="#" class="hover:text-white">Admissions</a></li>
                        <li><a href="#" class="hover:text-white">Resources</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="font-bold mb-3">Contact</h3>
                    <p class="text-gray-400 text-sm">Batangas State University<br>Batangas City, Philippines</p>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-6 pt-6 text-center text-sm text-gray-400">
                <p>&copy; 2026 Batangas State University. All rights reserved.</p>
            </div>
        </div>
    </footer>

</body>
</html>