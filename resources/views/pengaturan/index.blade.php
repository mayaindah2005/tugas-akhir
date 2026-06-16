<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Pengaturan</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Poppins}
body{background:#eef1f5;padding:40px}

.header{display:flex;justify-content:space-between;align-items:center;margin-bottom:25px}
.bell{position:relative;font-size:22px}
.badge{position:absolute;top:-6px;right:-8px;background:red;color:white;font-size:10px;padding:2px 6px;border-radius:50%}

.card{background:white;border-radius:18px;padding:30px;box-shadow:0 10px 25px rgba(0,0,0,.08);max-width:900px;margin:auto}

.tabs{display:flex;gap:30px;margin-bottom:25px}
.tab{color:#777;padding-bottom:10px;cursor:pointer}
.tab.active{color:#2f73d9;border-bottom:3px solid #2f73d9}

.photo-box{display:flex;gap:25px;align-items:center;margin-bottom:25px}
.photo{width:90px;height:90px;border-radius:50%}
.btn-upload{padding:10px 18px;border:1px solid #2f73d9;color:#2f73d9;background:white;border-radius:8px;cursor:pointer}
.small{font-size:12px;color:#888}

.form-group{margin-bottom:18px}
label{display:block;margin-bottom:6px}
input{width:100%;padding:12px;border-radius:10px;border:1px solid #ddd}

.actions{display:flex;justify-content:flex-end;margin-top:20px}
.btn{background:#2f73d9;color:white;padding:12px 22px;border:none;border-radius:10px;cursor:pointer}
</style>
</head>

<body>

<div class="header">
    <h2>Pengaturan</h2>
    <div class="bell">🔔 <div class="badge">1</div></div>
</div>

<div class="card">

    <div class="tabs">
        <div class="tab active" onclick="showTab('profil')">Profil</div>
        <div class="tab" onclick="showTab('password')">Ubah Password</div>
    </div>

    <!-- TAB PROFIL -->
    <div id="tab-profil">
        <form onsubmit="return simpanProfil(event)">
            <div class="photo-box">
                <img src="https://i.pravatar.cc/100" class="photo">
                <div>
                    <button type="button" class="btn-upload">Ubah Foto</button><br>
                    <span class="small">JPG/PNG, maks. 2MB</span>
                </div>
            </div>

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" value="Siti Nurhaliza">
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" value="siti.nurhaliza@guru.smpn1.sch.id">
            </div>

            <div class="form-group">
                <label>No. WhatsApp</label>
                <input type="text" value="081234567890">
            </div>

            <div class="actions">
                <button class="btn">Simpan Perubahan</button>
            </div>
        </form>
    </div>

    <!-- TAB PASSWORD -->
    <div id="tab-password" style="display:none">
        <form onsubmit="return simpanPassword(event)">
            <div class="form-group">
                <label>Password Lama</label>
                <input type="password" required>
            </div>

            <div class="form-group">
                <label>Password Baru</label>
                <input type="password" required>
            </div>

            <div class="form-group">
                <label>Konfirmasi Password Baru</label>
                <input type="password" required>
            </div>

            <div class="actions">
                <button class="btn">Simpan Password</button>
            </div>
        </form>
    </div>

</div>

<script>
function showTab(tab){
    const profil = document.getElementById("tab-profil");
    const password = document.getElementById("tab-password");
    const tabs = document.querySelectorAll(".tab");
    tabs.forEach(t => t.classList.remove("active"));

    if(tab === "profil"){
        profil.style.display="block";
        password.style.display="none";
        tabs[0].classList.add("active");
    }else{
        profil.style.display="none";
        password.style.display="block";
        tabs[1].classList.add("active");
    }
}

/* REDIRECT KE DASHBOARD */
function simpanProfil(e){
    e.preventDefault();
    alert("Profil berhasil disimpan!");
    window.location.href="/dashboard";
}

function simpanPassword(e){
    e.preventDefault();
    alert("Password berhasil diubah!");
    window.location.href="/dashboard";
}
</script>

</body>
</html>