<section class="about-astrologer-section" style="padding: 80px 0; background-color: #524748;">
    <div class="container">
        <div class="row align-items-center">
            <!-- Astrologer Image -->
            <div class="col-lg-6 mb-4 mb-lg-0">
                <img src="./images/goutham-abt.png" alt="Astrologer Image" style="width: 100%; height: auto; border-radius: 10px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);">
            </div>

            <!-- Astrologer Content -->
            <div class="col-lg-6">
                <div class="astrologer-content-box" style="color: #FFFFFF; text-align: left;">
                    <!-- Title Animation -->
                    <h2 id="astrologer-title" style="font-size: 34px; font-weight: 600; color: #FFD700;"></h2>

                    <script>
                        const text = "WELCOME PSYCHIC GOUTHAMGURU JI, GEORGIA'S MOST ESTEEMED ASTROLOGER.";
                        const titleElement = document.getElementById("astrologer-title");

                        let index = 0;

                        function displayLetter() {
                            if (index < text.length) {
                                titleElement.innerHTML += text[index];
                                index++;
                                setTimeout(displayLetter, 150); // Adjusted for smoother typing effect
                            } else {
                                setTimeout(() => {
                                    titleElement.innerHTML = "";
                                    index = 0;
                                    displayLetter();
                                }, 2000); // Longer pause after full text
                            }
                        }

                        displayLetter();
                    </script>

                    <!-- About Astrologer -->
                    <p style="font-size: 18px; color: #D3D3D3; line-height: 1.7; margin-top: 20px;">
                        Psychic Gouthamguru Ji, a renowned Vedic astrologer in Georgia, is known for offering transformative insights to individuals across the world. With years of experience and a deep understanding of Vedic traditions, he brings clarity and solutions to life's challenges.
                    </p>
                    <p style="font-size: 18px; color: #D3D3D3; line-height: 1.7;">
                        His expertise spans various astrology services, each tailored to address specific issues, ensuring personalized care and accurate guidance for his clients.
                    </p>

                    <!-- Services Offered -->
                    <div class="services-offered" style="margin-top: 30px;">
                        <h3 style="font-size: 26px; color: #FFD700;">Expert Services</h3>
                        <div style="display: flex; flex-wrap: wrap; gap: 15px; margin-top: 15px;">
                            <!-- Service 1 -->
                            <div style="flex: 1 1 45%; background: rgba(255, 255, 255, 0.1); padding: 15px; border-radius: 5px; text-align: center;">
                                <p style="font-size: 16px; color: #FFD700; font-weight: 500;">Love Problem Solutions</p>
                            </div>
                            <!-- Service 2 -->
                            <div style="flex: 1 1 45%; background: rgba(255, 255, 255, 0.1); padding: 15px; border-radius: 5px; text-align: center;">
                                <p style="font-size: 16px; color: #FFD700; font-weight: 500;">Negative Energy Removal</p>
                            </div>
                            <!-- Service 3 -->
                            <div style="flex: 1 1 45%; background: rgba(255, 255, 255, 0.1); padding: 15px; border-radius: 5px; text-align: center;">
                                <p style="font-size: 16px; color: #FFD700; font-weight: 500;">Psychic Readings</p>
                            </div>
                            <!-- Service 4 -->
                            <div style="flex: 1 1 45%; background: rgba(255, 255, 255, 0.1); padding: 15px; border-radius: 5px; text-align: center;">
                                <p style="font-size: 16px; color: #FFD700; font-weight: 500;">Spiritual Healing</p>
                            </div>
                            <!-- Service 5 (Full-width) -->
                            <div style="flex: 1 1 100%; background: rgba(255, 255, 255, 0.1); padding: 15px; border-radius: 5px; text-align: center;">
                                <p style="font-size: 16px; color: #FFD700; font-weight: 500;">Career Astrology Guidance</p>
                            </div>
                        </div>
                    </div>

                    <!-- Closing Paragraph -->
                    <p style="font-size: 18px; color: #D3D3D3; line-height: 1.7; margin-top: 20px;">
                        With a commitment to helping individuals achieve balance and fulfillment, Psychic Gouthamguru Ji has established a reputation for accuracy, empathy, and dedication in the field of astrology.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
