<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Document</title>
</head>
<body>
    <style>
.site-footer {
  background: #ffffff;
  border-top: 1px solid #e5e7eb;
  padding: 28px 60px;
  font-family: Arial, Helvetica, sans-serif;
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 12px;
}
.footer-logo {
  font-size: 18px;
  font-weight: 800;
  color: #071a4a;
  letter-spacing: 0.5px;
}
.footer-logo span { color: #1a4fd6; }
.footer-tagline {
  font-size: 16px;
   color: black;
  letter-spacing: 0.3px;
}
.footer-copy {
  font-size: 16px; 
  color: black;
}
@media (max-width: 600px) {
  .site-footer { padding: 24px; flex-direction: column; align-items: flex-start; }
}
</style>

<footer class="site-footer">
  <div>
    <div class="footer-logo">Ocean <span>Consultancy</span></div>
    <div class="footer-tagline">Navigating Business. Delivering Growth.</div>
  </div>
  <div class="footer-copy">© <?php echo date('Y'); ?> Ocean Consultancy. All rights reserved.</div>
</footer>                                        
</body>
</html>