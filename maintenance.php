<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Under Maintenance - Elegant Kaya</title>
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
        h1, h2 { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-primary to-accent min-h-screen flex items-center justify-center p-4">
    <div class="text-center text-white max-w-lg">
        <div class="mb-8">
            <i class="fas fa-tools text-6xl text-secondary mb-6 animate-pulse"></i>
            <h1 class="text-5xl font-serif font-bold mb-4">Under Maintenance</h1>
            <p class="text-xl text-white/80">
                We're currently performing scheduled maintenance to improve your experience.
            </p>
        </div>
        
        <div class="bg-white/10 backdrop-blur rounded-2xl p-8 mb-8">
            <h2 class="text-2xl font-serif font-bold mb-4">We'll Be Back Soon</h2>
            <p class="text-white/80 mb-6">
                Thank you for your patience. Our team is working hard to bring you an even better experience.
            </p>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="mailto:info@elegantkaya.com" class="bg-secondary hover:bg-white hover:text-primary text-white px-6 py-3 rounded-lg font-semibold transition inline-flex items-center justify-center">
                    <i class="fas fa-envelope mr-2"></i> Contact Us
                </a>
                <a href="https://wa.me/16493479242" target="_blank" class="bg-green-500 hover:bg-green-600 text-white px-6 py-3 rounded-lg font-semibold transition inline-flex items-center justify-center">
                    <i class="fab fa-whatsapp mr-2"></i> WhatsApp
                </a>
            </div>
        </div>
        
        <p class="text-white/60 text-sm">
            © <?php echo date('Y'); ?> Elegant Kaya. All rights reserved.
        </p>
    </div>
</body>
</html>

