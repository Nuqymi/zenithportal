<?php
$stmt = $db->query("SELECT * FROM company_info");
$company_info = [];
while ($row = $stmt->fetch()) {
    $company_info[$row['field_name']] = $row['field_value'];
}
?>

<div class="bg-primary text-white py-16">
    <div class="max-w-7xl mx-auto px-4">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Contact Us</h1>
        <p class="text-xl text-gray-300">Get in touch for your next project</p>
    </div>
</div>

<section class="py-16">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid md:grid-cols-2 gap-12">
            <div>
                <h2 class="text-3xl font-bold text-primary mb-6">Get In Touch</h2>
                <div class="space-y-6">
                    <div class="flex items-start">
                        <i class="fas fa-phone text-accent text-xl mr-4 mt-1"></i>
                        <div>
                            <h3 class="font-semibold text-primary">Phone</h3>
                            <p class="text-secondary"><?php echo htmlspecialchars($company_info['phone'] ?? '+60 12-345-6789'); ?></p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <i class="fas fa-envelope text-accent text-xl mr-4 mt-1"></i>
                        <div>
                            <h3 class="font-semibold text-primary">Email</h3>
                            <p class="text-secondary"><?php echo htmlspecialchars($company_info['email'] ?? 'info@zenithproperty.com'); ?></p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <i class="fas fa-map-marker-alt text-accent text-xl mr-4 mt-1"></i>
                        <div>
                            <h3 class="font-semibold text-primary">Address</h3>
                            <p class="text-secondary"><?php echo htmlspecialchars($company_info['address'] ?? 'Kuala Lumpur, Malaysia'); ?></p>
                        </div>
                    </div>
                </div>
               <div class="mt-8 h-64 bg-gray-300 rounded-lg overflow-hidden">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3983.771280085087!2d101.59486001131766!3d3.154912853102336!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31cc4f20dfac2761%3A0x5f0dfda7589d1e35!2sMenara%20Mitraland%2C%20D-23-01%2C%20Jalan%20PJU%205%2F1%2C%2047810%20Petaling%20Jaya%2C%20Selangor!5e0!3m2!1sen!2smy!4v1760528985913!5m2!1sen!2smy"
                    width="100%" 
                    height="100%" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
                </div>
            </div>
            
            <div>
    <h2 class="text-3xl font-bold text-primary mb-6">Send Us a Message</h2>

    <?php if (isset($inquiry_success)): ?>
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
        <?php echo htmlspecialchars($inquiry_success); ?>
    </div>
    <?php endif; ?>

    <form method="POST" class="space-y-6">
        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <label class="block text-primary font-semibold mb-2">Name *</label>
                <input type="text" name="name" required
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-accent focus:border-transparent">
            </div>
            <div>
                <label class="block text-primary font-semibold mb-2">Email *</label>
                <input type="email" name="email" required
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-accent focus:border-transparent">
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <label class="block text-primary font-semibold mb-2">Phone (Malaysia)</label>
                <div class="flex">
                    <span class="inline-flex items-center px-3 rounded-l-lg border border-gray-300 bg-gray-100 text-gray-600 text-sm">+60</span>
                    <input type="tel"
                           name="phone"
                           id="phone"
                           class="w-full border border-gray-300 rounded-r-lg px-4 py-3 focus:ring-2 focus:ring-accent focus:border-transparent"
                           placeholder="1XXXXXXXX"
                           pattern="[0-9]{8,11}"
                           oninput="updateFullPhone()"
                           required>
                </div>
                <input type="hidden" name="full_phone" id="full_phone">
            </div>

            <div>
                <label class="block text-primary font-semibold mb-2">Project Type *</label>
                <select name="project_type" required
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-accent focus:border-transparent">
                    <option value="">Select Project Type</option>
                    <option value="construction_consultation">Construction Consultation</option>
                    <option value="project_management">Project Management</option>
                    <option value="land_investment">Land Investment Advisory</option>
                    <option value="regulatory_approval">Regulatory Approval</option>
                    <option value="other">Other</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-primary font-semibold mb-2">Location</label>
            <input type="text" name="location"
                   class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-accent focus:border-transparent"
                   placeholder="Project location">
        </div>

        <div>
            <label class="block text-primary font-semibold mb-2">Message</label>
            <textarea name="message" rows="5"
                      class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-accent focus:border-transparent"
                      placeholder="Tell us about your project..."></textarea>
        </div>

        <button type="submit" name="submit_inquiry"
                class="bg-accent hover:bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold transition w-full md:w-auto">
            Send Message
        </button>
    </form>
</div>

<script>
function updateFullPhone() {
    const input = document.getElementById('phone');
    const fullPhone = document.getElementById('full_phone');
    fullPhone.value = '+60' + input.value.replace(/^0+/, '');
}
</script>

        </div>
    </div>
</section>