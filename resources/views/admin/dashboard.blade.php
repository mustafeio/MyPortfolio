
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Mustafe</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-950 text-white min-h-screen">

    <div class="flex min-h-screen">

        <!-- Sidebar -->
        <aside class="w-64 bg-slate-900 border-r border-slate-800 p-6">

            <h1 class="text-2xl font-bold text-blue-500 mb-10">
                MY Portfolio
            </h1>

            <nav class="space-y-3">

                <a href="{{ route('admin.profile.edit') }}"
                     class="block px-4 py-3 rounded-lg hover:bg-slate-800 transition">
                      Profile
                </a>
    
               <!-- <a href="{{ route('admin.dashboard') }}"
                   class="block bg-blue-600 p-3 rounded-lg">
                    Dashboard
                </a> -->

                <a href="{{ route('admin.projects.index') }}"
                   class="block text-slate-300 p-3 hover:bg-slate-800 rounded-lg">
                    Projects
                </a>

                <a href="{{ route('admin.certificates.index') }}"
                   class="block text-slate-300 p-3 hover:bg-slate-800 rounded-lg">
                    Certificates
                </a>

                <a href="{{ route('admin.skills.index') }}"
                   class="block text-slate-300 p-3 hover:bg-slate-800 rounded-lg">
                    Skills
                </a>

                <a href="{{ route('admin.education.index') }}"
                   class="block text-slate-300 p-3 hover:bg-slate-800 rounded-lg">
                    Education
                </a>

                <a href="{{ route('admin.messages.index') }}"
                   class="block text-slate-300 p-3 hover:bg-slate-800 rounded-lg">
                    Messages
                </a>

                <a href="{{ route('admin.settings.index') }}"
                   class="block text-slate-300 p-3 hover:bg-slate-800 rounded-lg">
                    Settings
                </a>

            </nav>



            <!-- Logout -->
            <form method="POST" action="{{ route('logout') }}" class="mt-7">
                @csrf

                <button type="submit"
                        class="text-red-400 hover:text-red-300">
                    Logout
                </button>
            </form>


            
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-10">

            <h2 class="text-3xl font-bold">
                Dashboard Overview
            </h2>

            <p class="text-slate-400 mt-2 mb-10">
                Welcome back! Manage your portfolio here.
            </p>

            <!-- Statistics -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <!-- Projects -->
                <div class="bg-slate-900 border border-slate-800 p-6 rounded-xl">

                    <p class="text-slate-400">Projects</p>

                    <h3 class="text-4xl font-bold mt-3 text-blue-400">
                        {{ $projectsCount }}
                    </h3>

                    <a href="{{ route('admin.projects.index') }}"
                       class="mt-4 inline-flex items-center gap-3 bg-slate-800 hover:bg-blue-600 px-5 py-2 rounded-lg transition font-medium whitespace-nowrap">
                        Manage Projects →
                    </a>

                </div>

                <!-- Certificates -->
                <div class="bg-slate-900 border border-slate-800 p-6 rounded-xl">

                    <p class="text-slate-400">Certificates</p>

                    <h3 class="text-4xl font-bold mt-3 text-blue-400">
                        {{ $certificatesCount }}
                    </h3>

                    <a href="{{ route('admin.certificates.index') }}"
                       class="mt-4 inline-flex items-center gap-3 bg-slate-800 hover:bg-blue-600 px-5 py-2 rounded-lg transition font-medium text-white whitespace-nowrap">
                        Manage Certificates →
                    </a>

                </div>

                <!-- Messages -->
                <div class="bg-slate-900 border border-slate-800 p-6 rounded-xl">

                    <p class="text-slate-400">Messages</p>

                    <h3 class="text-4xl font-bold mt-3 text-blue-400">
                        {{ $messagesCount }}
                    </h3>

                    <a href="{{ route('admin.messages.index') }}"
                       class="mt-4 inline-flex items-center gap-3 bg-slate-800 hover:bg-blue-600 px-5 py-2 rounded-lg transition font-medium">
                        View Messages →
                    </a>

                </div>

            </div>

        </main>

    </div>


</body>
</html>
