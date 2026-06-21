<?php $page_title = 'Technical Partners - AIPATECH Energy Limited'; ?>
<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<section class="py-16 bg-white">
    <div class="container mx-auto px-4 md:px-6">
        <div class="text-center mb-12" data-aos="fade-up">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Technical Partners</h1>
            <div class="w-24 h-1 bg-blue-600 mx-auto mb-6"></div>
            <p class="text-gray-600 max-w-2xl mx-auto">Strategic alliances with global technology leaders</p>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php
            $partners = [
                'James Fisher Corporation', 'Euro Gas Systems', 'EGSTech',
                'Waste Pipes and Drainage Nig Ltd', 'Tetraursler Engineering', 'West Africa Leasing Services'
            ];
            foreach($partners as $partner): ?>
            <div class="bg-gradient-to-r from-gray-50 to-white p-6 rounded-xl shadow-md hover:shadow-xl transition transform hover:-translate-y-2 text-center" data-aos="fade-up">
                <i class="fas fa-handshake text-5xl text-blue-600 mb-4"></i>
                <h3 class="text-xl font-bold text-gray-800"><?php echo $partner; ?></h3>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>