<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
<link href="https://fonts.googleapis.com/css2?family=Lato:wght@700;800;900&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  body { font-family: 'Poppins', sans-serif; background: #F4F9FC; color: #193546; min-height: 100vh; }
  .m-wrap { max-width: 520px; margin: 0 auto; padding: 130px 16px 60px; }
  .m-card { background: #fff; border: 1px solid #dce9f2; border-radius: 20px; padding: 28px; box-shadow: 0 16px 40px rgba(25, 53, 70, .08); }
  .m-card h1 { font-family: 'Lato', sans-serif; font-size: 24px; font-weight: 900; color: #065B98; margin-bottom: 8px; }
  .m-muted { color: #557082; font-size: 13px; line-height: 1.6; }
  .m-price { font-family: 'Lato', sans-serif; font-size: 36px; font-weight: 900; margin: 18px 0 2px; }
  .m-list { list-style: none; margin: 18px 0; font-size: 13.5px; }
  .m-list li { padding: 8px 0; border-bottom: 1px solid #eef5f9; }
  .m-list i { color: #0DB8D3; margin-right: 8px; }
  .m-btn { display: block; width: 100%; margin-top: 16px; padding: 14px; border: none; border-radius: 999px; background: linear-gradient(135deg, #065B98, #1B7FDC 55%, #0DB8D3); color: #fff; font: 700 14px 'Poppins', sans-serif; text-align: center; text-decoration: none; cursor: pointer; }
  .m-link { display: block; margin-top: 14px; text-align: center; font-size: 12.5px; font-weight: 600; color: #065B98; }
  .m-flash { margin-bottom: 16px; padding: 12px 16px; border-radius: 12px; font-size: 13px; font-weight: 600; background: #e3f6fa; border: 1px solid #0DB8D3; }
  .m-group { margin: 18px 0 8px; font-size: 12px; font-weight: 700; color: #557082; text-transform: uppercase; letter-spacing: .06em; }
  .m-option { display: flex; align-items: center; gap: 12px; margin-bottom: 8px; padding: 13px 14px; border: 1.5px solid #d9e7ef; border-radius: 12px; font-size: 13.5px; font-weight: 600; cursor: pointer; }
  .m-option:has(input:checked) { border-color: #0DB8D3; background: #F2F9FC; }
  .m-option input { accent-color: #065B98; }
  .m-sim { margin-bottom: 16px; padding: 10px 14px; border-radius: 12px; font-size: 12px; font-weight: 600; background: #fff7e0; border: 1px solid #f0c24b; color: #7a5600; }
  .m-qr { display: flex; justify-content: center; margin: 18px 0; }
  .m-code { margin: 14px 0; padding: 14px; border-radius: 12px; background: #F2F9FC; border: 1.5px dashed #0DB8D3; text-align: center; font: 800 20px 'Lato', monospace; letter-spacing: .08em; overflow-wrap: anywhere; }
  .m-steps { margin: 14px 0 4px 18px; font-size: 13px; line-height: 1.9; }
  .m-row { display: flex; justify-content: space-between; gap: 16px; padding: 9px 0; border-bottom: 1px solid #eef5f9; font-size: 13px; }
  .m-row strong { text-align: right; overflow-wrap: anywhere; }
  .m-btn:disabled { opacity: .65; cursor: wait; }
  @media print { .p2-header, .m-btn, .m-link { display: none !important; } .m-wrap { padding-top: 16px; } }
</style>
