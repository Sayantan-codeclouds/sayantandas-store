</div> <!-- .content-wrapper -->

<footer style="
    background:#1f2937; 
    color:#e5e7eb; 
    padding:40px 20px; 
    margin-top:auto;
">
    <div style="max-width:1200px; margin:0 auto; display:flex; flex-wrap:wrap; gap:40px;">

        <!-- Column 1: Branding -->
        <div style="flex:1; min-width:220px;">
            <h3 style="margin:0 0 10px; font-size:20px; font-weight:700; color:white;">
                Sayantan Store
            </h3>
            <p style="margin:0; font-size:14px; line-height:1.6; color:#cbd5e1;">
                Your trusted membership platform for exclusive content and premium learning.
            </p>
        </div>

        <!-- Column 2: Quick Links -->
        <div style="flex:1; min-width:200px;">
            <h4 style="margin-bottom:10px; color:white;">Quick Links</h4>
            <ul style="list-style:none; padding:0; margin:0; line-height:1.8;">
                <li><a href="/terms" target="_blank" style="color:#cbd5e1; text-decoration:none;">Terms & Conditions</a></li>
                <li><a href="/privacy" target="_blank" style="color:#cbd5e1; text-decoration:none;">Privacy Policy</a></li>
                <li><a href="/refund-policy" target="_blank" style="color:#cbd5e1; text-decoration:none;">Refund Policy</a></li>
                <li><a href="/contact" target="_blank" style="color:#cbd5e1; text-decoration:none;">Contact Us</a></li>
            </ul>
        </div>

        <!-- Column 3: Contact Info -->
        <div style="flex:1; min-width:220px;">
            <h4 style="margin-bottom:10px; color:white;">Office Address</h4>

            <p style="margin:0; font-size:14px; line-height:1.6; color:#cbd5e1;">
                Sayantan Store<br>
                12/3 ABC Residency<br>
                Salt Lake Sector V,<br>
                Kolkata – 700091, West Bengal, India<br>
                Phone: +91 98765 43210<br>
                Email: {{ env('MAIL_FROM_ADDRESS') }}
            </p>
        </div>
    </div>

    <!-- Bottom Line -->
    <div style="text-align:center; margin-top:30px; color:#94a3b8; font-size:14px;">
        © {{ date('Y') }} Sayantan Store. All rights reserved.
    </div>
</footer>

</body>
</html>
