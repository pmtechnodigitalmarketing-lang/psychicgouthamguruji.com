<form class="appointment-form" id="contactus" name="contact-us-form" action="form.php" method="post" style="background-color: #F5F5F5; padding: 40px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);">
    <h2 class="form-title" style="font-size: 30px; color: #333; text-align: center; margin-bottom: 20px;">
        Book an <strong style="color: #FF6347;">Appointment</strong>
    </h2>
    
    <div id="error_message" style="color: red; font-size: 14px; margin-bottom: 10px;"></div>
    
    <div class="form-group" style="margin-bottom: 20px;">
        <input class="form-control" type="text" name="first_name" id="name" placeholder="Your Name" required="required" style="width: 100%; padding: 15px; font-size: 16px; border: 1px solid #CCC; border-radius: 5px;">
    </div>
    
    <div class="form-group" style="margin-bottom: 20px;">
        <input class="form-control" type="email" name="email" id="email" placeholder="Your Email" required="required" style="width: 100%; padding: 15px; font-size: 16px; border: 1px solid #CCC; border-radius: 5px;">
    </div>
    
    <div class="form-group" style="margin-bottom: 20px;">
        <input class="form-control" type="tel" name="contact" id="phone" placeholder="Phone Number" required="required" style="width: 100%; padding: 15px; font-size: 16px; border: 1px solid #CCC; border-radius: 5px;">
    </div>

    <div class="form-group" style="margin-bottom: 20px;">
        <input class="form-control" type="time" name="time" id="time" required="required" style="width: 100%; padding: 15px; font-size: 16px; border: 1px solid #CCC; border-radius: 5px;">
    </div>
    
    <div class="form-group" style="margin-bottom: 20px;">
        <input class="form-control" type="text" name="place" id="place" placeholder="Location" required="required" style="width: 100%; padding: 15px; font-size: 16px; border: 1px solid #CCC; border-radius: 5px;">
    </div>
    
    <div class="form-group" style="margin-bottom: 20px;">
        <textarea class="form-control" name="comments" id="message" rows="5" placeholder="Your Message" required="required" style="width: 100%; padding: 15px; font-size: 16px; border: 1px solid #CCC; border-radius: 5px;"></textarea>
    </div>
    
    <div class="form-group" style="text-align: center;">
        <button type="submit" class="submit-button" name="submit" value="submit" style="background-color: #FF6347; color: #FFF; padding: 15px 30px; font-size: 18px; border: none; border-radius: 5px; cursor: pointer;">
            <i class="ico-check3"></i> Send Message
        </button>
    </div>
    
    <div id="form-messages" style="margin-top: 15px; text-align: center; color: #4CAF50;"></div>
    
    <div class="form_loader" style="display: none;"></div>
</form>
