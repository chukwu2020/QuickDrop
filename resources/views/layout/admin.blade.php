<!DOCTYPE html>
<html lang="en">

<head>
    <base href="/public">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery Admin Dashboard</title>
    <link rel="icon" type="image/png" href="admin_assets/images/favicon.png" sizes="16x16">
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

  <link rel="shortcut icon" href="{{ asset('assets/img/first_favicon.png') }}">



    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Optional: SweetAlert for alerts -->
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

    <!-- Optional: Remix icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
    @yield('head')

</head>


<body class="bg-gray-100 text-gray-900 min-h-screen flex">

    <!-- Sidebar (desktop only) -->
    @include('snippets.admin_sidebar')

    <!-- Main content -->
    <main class="flex-1 flex flex-col min-h-screen">

        <!-- Mobile Header -->
        @include('snippets.admin_mobileView')

        <!-- Desktop Header -->
        @include('snippets.admin_header')

             @yield('content')
        </section>

        <!-- Footer -->
        <footer style="bottom: 1px; position:fixed; width:100%;" class="bg-white border-t text-sm text-gray-600 p-4 mt-auto flex justify-between">
            <a href="{{route('users.listhidden')}}">  <p>© 2024 Delivery Admin Dashboard</p>
            <p>Built with ❤️ by You</p></a>
          
        </footer>
    </main>
</body>

</html>