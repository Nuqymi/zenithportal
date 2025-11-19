<?php
?>

<div class="min-h-screen bg-gray-100 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        <div>
            <div class="text-center">
                <h1 class="text-3xl font-bold text-primary mb-2">ZENITH</h1>
                <p class="text-secondary">Property Consultancy</p>
            </div>
            <h2 class="mt-6 text-center text-3xl font-bold text-primary">Admin Login</h2>
            <p class="mt-2 text-center text-sm text-secondary">Sign in to access the admin dashboard</p>
        </div>
        
        <?php if (isset($login_error)): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
            <i class="fas fa-exclamation-triangle mr-2"></i>
            <?php echo htmlspecialchars($login_error); ?>
        </div>
        <?php endif; ?>
        
        <form class="mt-8 space-y-6" method="POST">
            <div class="rounded-md shadow-sm -space-y-px">
                <div>
                    <label for="username" class="sr-only">Username</label>
                    <input id="username" name="username" type="text" required 
                           class="relative block w-full px-3 py-3 border border-gray-300 rounded-t-md placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-accent focus:border-accent focus:z-10 text-black"
                           placeholder="Username">
                </div>
                <div>
                    <label for="password" class="sr-only">Password</label>
                    <input id="password" name="password" type="password" required
                           class="relative block w-full px-3 py-3 border border-gray-300 rounded-b-md placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-accent focus:border-accent focus:z-10 text-black"
                           placeholder="Password">
                </div>
            </div>

            <div>
                <button type="submit" name="login" 
                        class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-accent hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-accent transition duration-150 ease-in-out">
                    <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                        <i class="fas fa-lock text-blue-300 group-hover:text-blue-200"></i>
                    </span>
                    Sign in to Dashboard
                </button>
            </div>
            
        </form>
        
        <div class="text-center">
            <a href="?page=home" class="text-accent hover:underline text-sm">
                ← Back to Website
            </a>
        </div>
    </div>
</div>