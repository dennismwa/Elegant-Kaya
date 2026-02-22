<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Server Error - Elegant Kaya</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#5C2C35',
                        secondary: '#C9A86A',
                        accent: '#00333E'
                    },
                    fontFamily: {
                        serif: ['Playfair Display', 'serif'],
                        sans: ['Inter', 'sans-serif']
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3 { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="bg-pearl min-h-screen flex items-center justify-center p-4">
    <div class="text-center max-w-lg">
        <div class="text-secondary text-9xl font-bold mb-6">500</div>
        <h1 class="text-4xl font-serif font-bold text-primary mb-4">Server Error</h1>
        <p class="text-xl text-gray-600 mb-8">
            Something went wrong on our end. We're working to fix it.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="/" class="bg-primary hover:bg-accent text-white px-8 py-3 rounded-lg font-semibold transition inline-flex items-center justify-center">
                <i class="fas fa-home mr-2"></i> Go Home
            </a>
            <a href="/contact" class="bg-secondary hover:bg-primary text-white px-8 py-3 rounded-lg font-semibold transition inline-flex items-center justify-center">
                <i class="fas fa-envelope mr-2"></i> Contact Us
            </a>
        </div>
    </div>
</body>
</html>

