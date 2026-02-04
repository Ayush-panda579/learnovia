<?php
// Privacy Policy Page
$page_title = "Privacy Policy - LearnOvia";
$current_page = "privacy";

include 'includes/header.php';
?>

<main class="flex-1">
    <!-- Privacy Policy Header -->
    <section class="w-full py-16 md:py-24 bg-gradient-to-br from-blue-100 via-purple-50 to-white">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl mx-auto text-center animate-fade-in">
                <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold text-gray-900 mb-6 tracking-tight">
                    Privacy Policy
                </h1>
                <p class="text-lg sm:text-xl text-gray-600 mb-4 max-w-2xl mx-auto">
                    Your privacy is important to us. This policy explains how we collect, use, and protect your information.
                </p>
                <p class="text-sm text-gray-500">
                    Last updated: <?php echo date('F j, Y'); ?>
                </p>
            </div>
        </div>
    </section>

    <!-- Privacy Policy Content -->
    <section class="w-full py-16 md:py-24 bg-gray-50">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl mx-auto space-y-12">
                
                <!-- Introduction -->
                <div class="bg-white p-8 rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300">
                    <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-4">Introduction</h2>
                    <p class="text-gray-600 leading-relaxed">
                        At LearnOvia, we are committed to protecting your privacy and ensuring the security of your personal information. 
                        This Privacy Policy explains how we collect, use, disclose, and safeguard your information when you visit our 
                        website and use our online learning platform.
                    </p>
                </div>

                <!-- Information We Collect -->
                <div class="bg-white p-8 rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300">
                    <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-4">Information We Collect</h2>
                    
                    <h3 class="text-xl font-semibold text-gray-800 mb-3">Personal Information</h3>
                    <p class="text-gray-600 mb-4">We may collect the following personal information:</p>
                    <ul class="list-disc pl-6 text-gray-600 mb-6 space-y-2">
                        <li>Name and contact information (email address, phone number)</li>
                        <li>Account credentials (username, password)</li>
                        <li>Profile information (bio, profile picture, learning preferences)</li>
                        <li>Payment information (billing address, payment method details)</li>
                        <li>Educational background and certifications</li>
                        <li>Course progress and completion data</li>
                    </ul>

                    <h3 class="text-xl font-semibold text-gray-800 mb-3">Automatically Collected Information</h3>
                    <p class="text-gray-600 mb-4">We automatically collect certain information when you use our platform:</p>
                    <ul class="list-disc pl-6 text-gray-600 mb-6 space-y-2">
                        <li>IP address and device information</li>
                        <li>Browser type and version</li>
                        <li>Operating system</li>
                        <li>Pages visited and time spent on our platform</li>
                        <li>Referring website information</li>
                        <li>Cookies and similar tracking technologies</li>
                    </ul>
                </div>

                <!-- How We Use Your Information -->
                <div class="bg-white p-8 rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300">
                    <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-4">How We Use Your Information</h2>
                    <p class="text-gray-600 mb-4">We use your information for the following purposes:</p>
                    <ul class="list-disc pl-6 text-gray-600 mb-6 space-y-2">
                        <li>Provide and maintain our learning platform services</li>
                        <li>Process course enrollments and payments</li>
                        <li>Track your learning progress and issue certificates</li>
                        <li>Send you course updates, newsletters, and promotional materials</li>
                        <li>Respond to your inquiries and provide customer support</li>
                        <li>Improve our platform and develop new features</li>
                        <li>Prevent fraud and ensure platform security</li>
                        <li>Comply with legal obligations</li>
                    </ul>
                </div>

                <!-- Information Sharing -->
                <div class="bg-white p-8 rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300">
                    <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-4">Information Sharing and Disclosure</h2>
                    <p class="text-gray-600 mb-4">We may share your information in the following circumstances:</p>
                    
                    <h3 class="text-xl font-semibold text-gray-800 mb-3">With Your Consent</h3>
                    <p class="text-gray-600 mb-4">We may share your information when you give us explicit consent to do so.</p>

                    <h3 class="text-xl font-semibold text-gray-800 mb-3">Service Providers</h3>
                    <p class="text-gray-600 mb-4">We may share information with third-party service providers who help us operate our platform:</p>
                    <ul class="list-disc pl-6 text-gray-600 mb-6 space-y-2">
                        <li>Payment processors (Stripe, PayPal)</li>
                        <li>Email service providers</li>
                        <li>Cloud hosting services</li>
                        <li>Analytics providers</li>
                        <li>Customer support tools</li>
                    </ul>

                    <h3 class="text-xl font-semibold text-gray-800 mb-3">Legal Requirements</h3>
                    <p class="text-gray-600 mb-6">We may disclose your information if required by law or to protect our rights and safety.</p>
                </div>

                <!-- Data Security -->
                <div class="bg-white p-8 rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300">
                    <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-4">Data Security</h2>
                    <p class="text-gray-600 mb-4">We implement appropriate security measures to protect your personal information:</p>
                    <ul class="list-disc pl-6 text-gray-600 mb-6 space-y-2">
                        <li>SSL encryption for data transmission</li>
                        <li>Secure servers and databases</li>
                        <li>Regular security audits and updates</li>
                        <li>Access controls and authentication</li>
                        <li>Employee training on data protection</li>
                    </ul>
                    <p class="text-gray-600">
                        However, no method of transmission over the internet is 100% secure. While we strive to protect 
                        your information, we cannot guarantee absolute security.
                    </p>
                </div>

                <!-- Cookies and Tracking -->
                <div class="bg-white p-8 rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300">
                    <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-4">Cookies and Tracking Technologies</h2>
                    <p class="text-gray-600 mb-4">We use cookies and similar technologies to:</p>
                    <ul class="list-disc pl-6 text-gray-600 mb-6 space-y-2">
                        <li>Remember your login information and preferences</li>
                        <li>Analyze platform usage and performance</li>
                        <li>Provide personalized content and recommendations</li>
                        <li>Deliver targeted advertisements</li>
                    </ul>
                    <p class="text-gray-600 mb-4">
                        You can control cookies through your browser settings. However, disabling cookies may affect 
                        your ability to use certain features of our platform.
                    </p>
                </div>

                <!-- Your Rights -->
                <div class="bg-white p-8 rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300">
                    <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-4">Your Privacy Rights</h2>
                    <p class="text-gray-600 mb-4">Depending on your location, you may have the following rights:</p>
                    <ul class="list-disc pl-6 text-gray-600 mb-6 space-y-2">
                        <li><strong>Access:</strong> Request access to your personal information</li>
                        <li><strong>Correction:</strong> Request correction of inaccurate information</li>
                        <li><strong>Deletion:</strong> Request deletion of your personal information</li>
                        <li><strong>Portability:</strong> Request a copy of your data in a portable format</li>
                        <li><strong>Opt-out:</strong> Unsubscribe from marketing communications</li>
                        <li><strong>Restriction:</strong> Request restriction of processing</li>
                    </ul>
                    <p class="text-gray-600">
                        To exercise these rights, please contact us at 
                        <a href="mailto:privacy@learnovia.com" class="text-blue-600 hover:underline">privacy@learnovia.com</a>.
                    </p>
                </div>

                <!-- Data Retention -->
                <div class="bg-white p-8 rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300">
                    <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-4">Data Retention</h2>
                    <p class="text-gray-600 mb-4">We retain your personal information for as long as necessary to:</p>
                    <ul class="list-disc pl-6 text-gray-600 mb-6 space-y-2">
                        <li>Provide our services to you</li>
                        <li>Comply with legal obligations</li>
                        <li>Resolve disputes and enforce agreements</li>
                        <li>Maintain course completion records and certificates</li>
                    </ul>
                    <p class="text-gray-600">
                        When you delete your account, we will delete or anonymize your personal information, 
                        except where we are required to retain it by law.
                    </p>
                </div>

                <!-- International Transfers -->
                <div class="bg-white p-8 rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300">
                    <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-4">International Data Transfers</h2>
                    <p class="text-gray-600">
                        Your information may be transferred to and processed in countries other than your own. 
                        We ensure that such transfers comply with applicable data protection laws and implement 
                        appropriate safeguards to protect your information.
                    </p>
                </div>

                <!-- Children's Privacy -->
                <div class="bg-white p-8 rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300">
                    <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-4">Children's Privacy</h2>
                    <p class="text-gray-600">
                        Our platform is not intended for children under 13 years of age. We do not knowingly 
                        collect personal information from children under 13. If you believe we have collected 
                        information from a child under 13, please contact us immediately.
                    </p>
                </div>

                <!-- Changes to Privacy Policy -->
                <div class="bg-white p-8 rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300">
                    <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-4">Changes to This Privacy Policy</h2>
                    <p class="text-gray-600">
                        We may update this Privacy Policy from time to time. We will notify you of any material 
                        changes by posting the new policy on this page and updating the "Last updated" date. 
                        We encourage you to review this policy periodically.
                    </p>
                </div>

                <!-- Contact Information -->
                <div class="bg-white p-8 rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300">
                    <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-4">Contact Us</h2>
                    <p class="text-gray-600 mb-4">
                        If you have any questions about this Privacy Policy or our privacy practices, please contact us:
                    </p>
                    <div class="bg-gray-100 p-6 rounded-lg">
                        <h3 class="font-semibold text-gray-800 mb-3">LearnOvia Privacy Team</h3>
                        <p class="text-gray-600 mb-2">
                            <strong>Email:</strong> 
                            <a href="mailto:privacy@learnovia.com" class="text-blue-600 hover:underline">privacy@learnovia.com</a>
                        </p>
                        <p class="text-gray-600 mb-2">
                            <strong>Address:</strong> 123 Learning Street, Education City, EC 12345
                        </p>
                        <p class="text-gray-600">
                            <strong>Phone:</strong> +1 (555) 123-4567
                        </p>
                    </div>
                </div>

                <!-- GDPR Compliance -->
                <div class="bg-white p-8 rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300">
                    <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-4">GDPR Compliance</h2>
                    <p class="text-gray-600 mb-4">
                        If you are located in the European Union, you have additional rights under the 
                        General Data Protection Regulation (GDPR):
                    </p>
                    <ul class="list-disc pl-6 text-gray-600 mb-6 space-y-2">
                        <li>Right to be informed about data processing</li>
                        <li>Right to access your personal data</li>
                        <li>Right to rectification of inaccurate data</li>
                        <li>Right to erasure ("right to be forgotten")</li>
                        <li>Right to restrict processing</li>
                        <li>Right to data portability</li>
                        <li>Right to object to processing</li>
                        <li>Rights related to automated decision-making</li>
                    </ul>
                    <p class="text-gray-600">
                        Our lawful basis for processing your data includes consent, contract performance, 
                        legal obligations, and legitimate interests.
                    </p>
                </div>

                <!-- California Privacy Rights -->
                <div class="bg-white p-8 rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300">
                    <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-4">California Privacy Rights (CCPA)</h2>
                    <p class="text-gray-600 mb-4">
                        If you are a California resident, you have specific rights under the California Consumer Privacy Act (CCPA):
                    </p>
                    <ul class="list-disc pl-6 text-gray-600 mb-6 space-y-2">
                        <li>Right to know what personal information is collected</li>
                        <li>Right to delete personal information</li>
                        <li>Right to opt-out of the sale of personal information</li>
                        <li>Right to non-discrimination for exercising privacy rights</li>
                    </ul>
                    <p class="text-gray-600">
                        <strong>Note:</strong> We do not sell your personal information to third parties.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact CTA -->
    <section class="w-full py-16 bg-gradient-to-r from-blue-600 to-purple-600">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mx-auto text-center">
                <h2 class="text-3xl font-bold text-white mb-6">
                    Questions About Your Privacy?
                </h2>
                <p class="text-blue-100 mb-8 text-lg">
                    Our privacy team is here to help. Contact us with any questions or concerns about how we handle your data.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="mailto:privacy@learnovia.com" 
                       class="inline-flex items-center justify-center px-6 py-3 bg-white text-blue-600 rounded-lg hover:bg-gray-100 transition-colors font-medium shadow-md">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" height = "100" width = "100"/>
                            <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" height = "100" width = "100"/>
                        </svg>
                        Email Privacy Team
                    </a>
                    <a href="contact.php" 
                       class="inline-flex items-center justify-center px-6 py-3 bg-transparent border-2 border-white text-white rounded-lg hover:bg-white hover:text-blue-600 transition-colors font-medium">
                        Contact Support
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>

<!-- Custom CSS for Animations -->
<style>
    .animate-fade-in {
        animation: fadeIn 1s ease-in-out;
    }

    @keyframes fadeIn {
        0% { opacity: 0; transform: translateY(20px); }
        100% { opacity: 1; transform: translateY(0); }
    }
</style>