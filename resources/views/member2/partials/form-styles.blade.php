<style>
.module-toolbar{display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;margin:20px 0 18px}
.module-search{display:flex;gap:9px;flex:1;max-width:520px}.module-search .form-input{min-width:0}
.module-table-wrap{overflow-x:auto}.module-table{width:100%;border-collapse:collapse;min-width:620px}
.module-table th,.module-table td{padding:14px 13px;border-bottom:1px solid var(--line);text-align:left;font-size:12px}
.module-table th{color:var(--muted);font-size:10px;text-transform:uppercase;letter-spacing:.1em}
.module-table td{color:var(--ink)}.module-table tr:last-child td{border-bottom:0}
.module-actions{display:flex;gap:8px;align-items:center}.module-actions form{margin:0}
.module-card{border:1px solid var(--line);border-radius:22px;padding:22px;background:var(--surface-raised);box-shadow:var(--shadow-card)}
.page-heading + .module-card{margin-top:20px}
.module-form{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:17px}.module-field{min-width:0}.module-field.full{grid-column:1/-1}
.module-details{display:grid;grid-template-columns:1fr;gap:0;margin:0}.module-detail{display:grid;grid-template-columns:minmax(145px,.8fr) minmax(0,2fr);align-items:start;gap:20px;border-bottom:1px solid var(--line);padding:15px 0}
.module-detail:last-child{border-bottom:0}.module-detail dt{color:var(--muted);font-size:10px;font-weight:700;letter-spacing:.1em;text-transform:uppercase}.module-detail dd{margin:0;color:var(--ink);font-size:14px;font-weight:600;overflow-wrap:anywhere}.module-details+.module-footer{border-top:1px solid var(--line);padding-top:16px}
.module-field label{display:block;margin-bottom:7px;color:var(--ink);font-size:12px;font-weight:700}
.module-field .form-input{min-height:44px}.module-footer{display:flex;justify-content:flex-end;gap:10px;margin-top:20px}
.module-muted{color:var(--muted)}.module-empty{text-align:center;padding:35px;color:var(--muted)}
.module-pagination{margin-top:18px}.module-pagination nav{display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap}
.module-pagination a,.module-pagination span{font-size:12px}
@media(max-width:650px){.module-form{grid-template-columns:1fr}.module-field.full{grid-column:auto}.module-card{padding:17px}.module-toolbar{align-items:stretch}.module-search{max-width:none}.module-detail{grid-template-columns:1fr;gap:5px}}
</style>
