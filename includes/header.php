<!DOCTYPE html>
<html>
<head>
<title>RMS - Restaurant System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
* { box-sizing: border-box; }
body { background: #FFF8F5; margin: 0; font-family: 'Segoe UI', sans-serif; }

.nav-btn {
    display: flex; align-items: center; gap: 10px;
    padding: 10px 12px; border-radius: 8px;
    color: rgba(255,200,150,0.6); font-size: 14px;
    text-decoration: none; transition: all 0.15s;
    border: none; background: transparent; width: 100%;
}
.nav-btn:hover { background: rgba(255,120,50,0.12); color: #ffcba0; }
.nav-active { background: #C0430A !important; color: #fff !important; font-weight: 500; }

.page-title { font-size: 22px; font-weight: 700; color: #1C0A00; margin-bottom: 4px; }
.page-sub   { font-size: 13px; color: #b07060; margin-bottom: 24px; }

.stat-card {
    background: #fff; border-radius: 12px;
    padding: 16px 20px; border: 0.5px solid #f0d5c8;
}
.stat-label { font-size: 11px; color: #b07060; font-weight: 600; letter-spacing: 0.5px; margin-bottom: 6px; }
.stat-val   { font-size: 26px; font-weight: 700; color: #1C0A00; }

.card-hover { transition: 0.2s; }
.card-hover:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 24px rgba(192,67,10,0.12) !important;
}

.btn-primary-custom {
    background: #C0430A; color: #fff;
    border: none; border-radius: 8px;
    padding: 10px 20px; font-weight: 500;
    cursor: pointer;
}
.btn-primary-custom:hover { background: #A03508; }

table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 10px; font-size: 13px; border: 0.5px solid #f0d5c8; }
th { padding: 10px 12px; text-align: left; font-size: 11px; color: #b07060; font-weight: 600; border-bottom: 0.5px solid #f0d5c8; background: #FFF5F0; }
td { padding: 10px 12px; color: #333; border-bottom: 0.5px solid #fdf0ea; }

.form-control { border-radius: 8px !important; border: 0.5px solid #f0d5c8 !important; background: #FFFAF8 !important; }
.form-control:focus { border-color: #C0430A !important; box-shadow: none !important; }
</style>    
</head>
<body>