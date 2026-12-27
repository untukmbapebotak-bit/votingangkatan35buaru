const SHARED_SECRET = 'GANTI_DENGAN_SECRET_GOOGLE_APPS_SCRIPT';

function doPost(e) {
  try {
    const body = JSON.parse((e.postData && e.postData.contents) || '{}');
    if (!body.secret || body.secret !== SHARED_SECRET) {
      return json_({ ok: false, message: 'Unauthorized' });
    }
    const ss = SpreadsheetApp.getActiveSpreadsheet();
    let summary = ss.getSheetByName('Rekap Voting') || ss.insertSheet('Rekap Voting');
    summary.clearContents();
    summary.getRange(1, 1, 4, 2).setValues([
      ['Informasi', 'Nilai'],
      ['Waktu sinkronisasi', body.sent_at || new Date().toISOString()],
      ['Total siswa terdaftar', Number(body.total_voters || 0)],
      ['Total suara masuk', Number(body.total_votes || 0)]
    ]);
    summary.getRange(1, 1, 1, 2).setFontWeight('bold').setBackground('#6558d3').setFontColor('#ffffff');
    summary.autoResizeColumns(1, 2);

    let detail = ss.getSheetByName('Detail Kandidat') || ss.insertSheet('Detail Kandidat');
    detail.clearContents();
    const rows = [['Nama Kandidat', 'Jumlah Suara']];
    (body.candidates || []).forEach(c => rows.push([String(c.name || ''), Number(c.votes || 0)]));
    detail.getRange(1, 1, rows.length, 2).setValues(rows);
    detail.getRange(1, 1, 1, 2).setFontWeight('bold').setBackground('#2699d6').setFontColor('#ffffff');
    detail.autoResizeColumns(1, 2);
    return json_({ ok: true, message: 'Rekap berhasil diperbarui', rows: rows.length - 1 });
  } catch (err) {
    return json_({ ok: false, message: String(err) });
  }
}

function doGet() {
  return json_({ ok: true, service: "Voting Name A'35 Google Sheets endpoint" });
}

function json_(obj) {
  return ContentService.createTextOutput(JSON.stringify(obj))
    .setMimeType(ContentService.MimeType.JSON);
}
