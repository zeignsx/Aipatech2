<?php $page_title = 'Our Clients - AIPATECH Energy Limited'; ?>
<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<section class="py-16 bg-white">
    <div class="container mx-auto px-4 md:px-6">
        <div class="text-center mb-12" data-aos="fade-up">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Our Prestigious Clients</h1>
            <div class="w-24 h-1 bg-blue-600 mx-auto mb-6"></div>
            <p class="text-gray-600 max-w-2xl mx-auto">Trusted by industry leaders worldwide</p>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6 items-center">
            <?php
            $clients = ['Shell', 'ExxonMobil', 'Chevron', 'NLNG', 'Halliburton', 'Total E&P'];
            foreach($clients as $client): ?>
            <div class="bg-gray-50 p-6 rounded-xl text-center hover:shadow-xl transition transform hover:-translate-y-2" data-aos="fade-up">
                <div class="w-24 h-24 mx-auto bg-gradient-to-br from-blue-100 to-blue-50 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-building text-4xl text-blue-600"></i>
                </div>
                <h3 class="font-bold text-gray-800"><?php echo $client; ?></h3>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>