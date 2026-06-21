<?php $page_title = 'HSES Policy - AIPATECH Energy Limited'; ?>
<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<section class="py-16 bg-white">
    <div class="container mx-auto px-4 md:px-6">
        <div class="text-center mb-12" data-aos="fade-up">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">HSES Policy</h1>
            <div class="w-24 h-1 bg-blue-600 mx-auto mb-6"></div>
            <p class="text-gray-600">Health, Safety, Environment & Security - Our Commitment to Excellence</p>
        </div>
        
        <div class="grid md:grid-cols-2 gap-8">
            <?php
            $policies = [
                ['icon' => 'fa-heartbeat', 'title' => 'Health Policy', 'desc' => 'We prioritize the health and well-being of our employees, contractors, and communities through regular medical checks, wellness programs, and strict health standards.', 'color' => 'red'],
                ['icon' => 'fa-shield-alt', 'title' => 'Safety Policy', 'desc' => 'Zero harm is our goal. We maintain rigorous safety protocols, regular training, and continuous improvement in all our operations.', 'color' => 'orange'],
                ['icon' => 'fa-leaf', 'title' => 'Environmental Protection', 'desc' => 'We are committed to minimizing our environmental footprint through sustainable practices, waste reduction, and pollution control measures.', 'color' => 'green'],
                ['icon' => 'fa-lock', 'title' => 'Security Policy', 'desc' => 'We ensure the security of our personnel, assets, and information through comprehensive security systems and protocols.', 'color' => 'blue'],
                ['icon' => 'fa-tools', 'title' => 'Equipment Maintenance', 'desc' => 'Regular inspection, preventive maintenance, and adherence to manufacturer specifications ensure safe and reliable equipment operation.', 'color' => 'purple']
            ];
            
            foreach($policies as $policy): ?>
            <div class="bg-gray-50 p-6 rounded-xl hover:shadow-xl transition" data-aos="fade-up">
                <div class="w-16 h-16 bg-gradient-to-r from-<?php echo $policy['color']; ?>-500 to-<?php echo $policy['color']; ?>-600 rounded-lg flex items-center justify-center mb-4">
                    <i class="fas <?php echo $policy['icon']; ?> text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3"><?php echo $policy['title']; ?></h3>
                <p class="text-gray-600"><?php echo $policy['desc']; ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>