<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>TechLearn — Login</title>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet"/>
  <style>
    *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
    body{font-family:'DM Sans',sans-serif;min-height:100vh;display:flex;flex-direction:column;align-items:center;justify-content:center;background:#0f172a;overflow:hidden;position:relative;padding:24px;}
    .bg{position:fixed;top:0;left:0;right:0;bottom:0;background:linear-gradient(135deg,#0f172a 0%,#1e1b4b 50%,#0f2027 100%);z-index:0;}
    .c1{position:fixed;width:500px;height:500px;background:#6366f1;border-radius:50%;filter:blur(100px);opacity:0.12;top:-150px;left:-100px;animation:fl 8s ease-in-out infinite;}
    .c2{position:fixed;width:400px;height:400px;background:#06b6d4;border-radius:50%;filter:blur(100px);opacity:0.1;bottom:-100px;right:-100px;animation:fl 8s ease-in-out infinite;animation-delay:3s;}
    .c3{position:fixed;width:300px;height:300px;background:#8b5cf6;border-radius:50%;filter:blur(80px);opacity:0.1;top:50%;left:50%;animation:fl 6s ease-in-out infinite;animation-delay:1.5s;}
    @keyframes fl{0%,100%{transform:translateY(0) scale(1)}50%{transform:translateY(-40px) scale(1.1)}}
    .wrap{position:relative;z-index:1;width:100%;max-width:460px;}
    .brand{text-align:center;margin-bottom:24px;}
    .brand-logo{width:60px;height:60px;background:linear-gradient(135deg,#6366f1,#8b5cf6);border-radius:18px;display:inline-flex;align-items:center;justify-content:center;margin-bottom:12px;box-shadow:0 8px 32px rgba(99,102,241,0.5);}
    .brand-logo svg{width:32px;height:32px;fill:white;}
    .brand h1{font-family:'Playfair Display',serif;font-size:32px;font-weight:700;color:white;margin-bottom:6px;}
    .brand p{font-size:14px;color:rgba(255,255,255,0.55);margin-bottom:14px;}
    .pills{display:flex;align-items:center;justify-content:center;gap:16px;}
    .pill{font-size:12px;color:rgba(255,255,255,0.5);display:flex;align-items:center;gap:5px;}
    .dot{width:7px;height:7px;border-radius:50%;display:inline-block;}
    .card{background:white;border-radius:24px;padding:36px 32px;box-shadow:0 24px 80px rgba(0,0,0,0.5);}
    .top-tabs{display:flex;gap:4px;background:#f1f5f9;border-radius:12px;padding:4px;margin-bottom:22px;}
    .top-tab{flex:1;padding:10px;border:none;border-radius:9px;background:transparent;font-family:'DM Sans',sans-serif;font-size:13.5px;font-weight:600;color:#94a3b8;cursor:pointer;transition:all 0.2s;}
    .top-tab.active{background:white;color:#0f172a;box-shadow:0 2px 8px rgba(0,0,0,0.1);}
    .sub-toggle{display:flex;gap:6px;margin-bottom:18px;}
    .sub-btn{flex:1;padding:9px;border:1.5px solid #e2e8f0;border-radius:8px;background:white;font-family:'DM Sans',sans-serif;font-size:13px;font-weight:600;color:#94a3b8;cursor:pointer;transition:all 0.2s;}
    .sub-btn.active{border-color:#6366f1;color:#6366f1;background:#eef2ff;}
    .form-title{font-size:17px;font-weight:700;color:#0f172a;margin-bottom:16px;}
    .fg{margin-bottom:13px;}
    label{display:block;font-size:11.5px;font-weight:700;color:#475569;margin-bottom:5px;text-transform:uppercase;letter-spacing:0.6px;}
    input,select{width:100%;padding:11px 14px;background:#f8fafc;border:1.5px solid #e2e8f0;border-radius:10px;font-family:'DM Sans',sans-serif;font-size:14px;color:#0f172a;outline:none;transition:all 0.2s;}
    input:focus,select:focus{border-color:#6366f1;background:white;box-shadow:0 0 0 3px rgba(99,102,241,0.12);}
    .btn{width:100%;padding:13px;background:linear-gradient(135deg,#6366f1,#8b5cf6);color:white;border:none;border-radius:10px;font-family:'DM Sans',sans-serif;font-size:15px;font-weight:700;cursor:pointer;margin-top:6px;transition:all 0.2s;box-shadow:0 4px 16px rgba(99,102,241,0.4);}
    .btn:hover{transform:translateY(-1px);box-shadow:0 8px 24px rgba(99,102,241,0.5);}
    .btn.loading{opacity:0.7;pointer-events:none;}
    .err{display:none;background:#fff1f2;border:1px solid #fecdd3;color:#be123c;font-size:13px;padding:10px 14px;border-radius:8px;margin-top:10px;}
    .suc{display:none;background:#f0fdf4;border:1px solid #bbf7d0;color:#166534;font-size:13px;padding:10px 14px;border-radius:8px;margin-top:10px;}
    .panel{display:none;}.panel.active{display:block;}
    .row2{display:grid;grid-template-columns:1fr 1fr;gap:10px;}
    .footer{text-align:center;font-size:12px;color:rgba(255,255,255,0.3);margin-top:16px;position:relative;z-index:1;}
  </style>
</head>
<body>
<div class="bg"></div>
<div class="c1"></div>
<div class="c2"></div>
<div class="c3"></div>

<div class="wrap">
  <div class="brand">
    <div class="brand-logo">
      <svg viewBox="0 0 24 24"><path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"/></svg>
    </div>
    <h1>TechLearn</h1>
    <p>Your gateway to tech excellence</p>
    <div class="pills">
      <div class="pill"><span class="dot" style="background:#6366f1"></span>10+ Courses</div>
      <div class="pill"><span class="dot" style="background:#06b6d4"></span>Expert Teachers</div>
      <div class="pill"><span class="dot" style="background:#8b5cf6"></span>Learn Anytime</div>
    </div>
  </div>

  <div class="card">
    <div class="top-tabs">
      <button class="top-tab active" onclick="switchMain('login',this)">Login</button>
      <button class="top-tab" onclick="switchMain('register',this)">Create Account</button>
    </div>

    <!-- LOGIN -->
    <div class="panel active" id="main-login">
      <div class="sub-toggle">
        <button class="sub-btn active" onclick="switchPanel('student',this)">Student</button>
        <button class="sub-btn" onclick="switchPanel('admin',this)">Admin</button>
      </div>
      <div class="panel active" id="panel-student">
        <div class="form-title">Student Login</div>
        <div class="fg"><label>Email</label><input type="email" id="stu-email" placeholder="your@email.com"/></div>
        <div class="fg"><label>Password</label><input type="password" id="stu-pass" placeholder="••••••••"/></div>
        <button class="btn" id="stu-btn" onclick="studentLogin()">Sign In →</button>
        <div class="err" id="stu-error"></div>
        <div class="suc" id="stu-success">Login successful! Redirecting...</div>
      </div>
      <div class="panel" id="panel-admin">
        <div class="form-title">Admin Login</div>
        <div class="fg"><label>Admin Email</label><input type="email" id="adm-email" placeholder="admin@techlearn.com"/></div>
        <div class="fg"><label>Password</label><input type="password" id="adm-pass" placeholder="••••••••"/></div>
        <button class="btn" id="adm-btn" onclick="adminLogin()">Sign In →</button>
        <div class="err" id="adm-error"></div>
        <div class="suc" id="adm-success">Login successful! Redirecting...</div>
      </div>
    </div>

    <!-- REGISTER -->
    <div class="panel" id="main-register">
      <div class="form-title">Create Student Account</div>
      <div class="row2">
        <div class="fg"><label>Full Name</label><input type="text" id="reg-name" placeholder="Your name"/></div>
        <div class="fg"><label>Occupation</label>
          <select id="reg-occ">
            <option value="">Select...</option>
            <option>Student</option>
            <option value="under graduate">Under Graduate</option>
            <option value="Web Designer">Web Designer</option>
            <option value="Web Developer">Web Developer</option>
            <option value="Software Engineer">Software Engineer</option>
            <option>Other</option>
          </select>
        </div>
      </div>
      <div class="fg"><label>Email</label><input type="email" id="reg-email" placeholder="your@email.com"/></div>
      <div class="row2">
        <div class="fg"><label>Password</label><input type="password" id="reg-pass" placeholder="••••••••"/></div>
        <div class="fg"><label>Confirm</label><input type="password" id="reg-pass2" placeholder="••••••••"/></div>
      </div>
      <button class="btn" id="reg-btn" onclick="registerStudent()">Create Account →</button>
      <div class="err" id="reg-error"></div>
      <div class="suc" id="reg-success"></div>
    </div>
  </div>
</div>

<div class="footer">TechLearn © 2026 — All rights reserved</div>

<script>
function switchMain(name,btn){
  document.querySelectorAll('.top-tab').forEach(b=>b.classList.remove('active'));
  ['login','register'].forEach(n=>document.getElementById('main-'+n).classList.remove('active'));
  document.getElementById('main-'+name).classList.add('active');
  btn.classList.add('active');
}
function switchPanel(name,btn){
  document.querySelectorAll('.sub-btn').forEach(b=>b.classList.remove('active'));
  ['student','admin'].forEach(n=>document.getElementById('panel-'+n).classList.remove('active'));
  document.getElementById('panel-'+name).classList.add('active');
  btn.classList.add('active');
}
function studentLogin(){
  const email=document.getElementById('stu-email').value.trim();
  const pass=document.getElementById('stu-pass').value.trim();
  const err=document.getElementById('stu-error');
  const suc=document.getElementById('stu-success');
  const btn=document.getElementById('stu-btn');
  err.style.display='none';suc.style.display='none';
  if(!email||!pass){err.textContent='Please fill in all fields.';err.style.display='block';return;}
  btn.classList.add('loading');btn.textContent='Signing in...';
  fetch('Student/studentLogin.php',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:`checkLogemail=1&stuLogEmail=${encodeURIComponent(email)}&stuLogPass=${encodeURIComponent(pass)}`})
  .then(r=>r.json()).then(data=>{
    btn.classList.remove('loading');btn.textContent='Sign In →';
    if(data==1){suc.style.display='block';setTimeout(()=>window.location.href='Student/studentDashboard.php',1000);}
    else{err.textContent='Invalid email or password.';err.style.display='block';}
  }).catch(()=>{btn.classList.remove('loading');btn.textContent='Sign In →';err.textContent='Unable to connect to server.';err.style.display='block';});
}
function adminLogin(){
  const email=document.getElementById('adm-email').value.trim();
  const pass=document.getElementById('adm-pass').value.trim();
  const err=document.getElementById('adm-error');
  const suc=document.getElementById('adm-success');
  const btn=document.getElementById('adm-btn');
  err.style.display='none';suc.style.display='none';
  if(!email||!pass){err.textContent='Please fill in all fields.';err.style.display='block';return;}
  btn.classList.add('loading');btn.textContent='Signing in...';
  fetch('Admin/admin.php',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:`checkLogemail=1&adminLogEmail=${encodeURIComponent(email)}&adminLogPass=${encodeURIComponent(pass)}`})
  .then(r=>r.json()).then(data=>{
    btn.classList.remove('loading');btn.textContent='Sign In →';
    if(data==1){suc.style.display='block';setTimeout(()=>window.location.href='Admin/adminDashboard.php',1000);}
    else{err.textContent='Invalid admin credentials.';err.style.display='block';}
  }).catch(()=>{btn.classList.remove('loading');btn.textContent='Sign In →';err.textContent='Unable to connect to server.';err.style.display='block';});
}
function registerStudent(){
  const name=document.getElementById('reg-name').value.trim();
  const email=document.getElementById('reg-email').value.trim();
  const pass=document.getElementById('reg-pass').value.trim();
  const pass2=document.getElementById('reg-pass2').value.trim();
  const occ=document.getElementById('reg-occ').value;
  const err=document.getElementById('reg-error');
  const suc=document.getElementById('reg-success');
  const btn=document.getElementById('reg-btn');
  err.style.display='none';suc.style.display='none';
  if(!name||!email||!pass||!pass2||!occ){err.textContent='Please fill in all fields.';err.style.display='block';return;}
  if(pass!==pass2){err.textContent='Passwords do not match!';err.style.display='block';return;}
  if(pass.length<4){err.textContent='Password must be at least 4 characters.';err.style.display='block';return;}
  btn.classList.add('loading');btn.textContent='Creating account...';
  fetch('Student/studentRegister.php',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:`register=1&stu_name=${encodeURIComponent(name)}&stu_email=${encodeURIComponent(email)}&stu_pass=${encodeURIComponent(pass)}&stu_occ=${encodeURIComponent(occ)}`})
  .then(r=>r.json()).then(data=>{
    btn.classList.remove('loading');btn.textContent='Create Account →';
    if(data.status==1){suc.textContent=data.msg;suc.style.display='block';setTimeout(()=>switchMain('login',document.querySelector('.top-tab')),2000);}
    else{err.textContent=data.msg;err.style.display='block';}
  }).catch(()=>{btn.classList.remove('loading');btn.textContent='Create Account →';err.textContent='Unable to connect to server.';err.style.display='block';});
}
</script>
</body>
</html>