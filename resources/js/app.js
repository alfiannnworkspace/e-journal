
import './echo';

console.log("🚀 STATUS: APP.JS BERHASIL DIMUAT!");
console.log("🔍 Mengecek variabel Echo:", window.Echo ? "ECHO ADA ✅" : "ECHO KOSONG ❌");

// Kita jalankan langsung tanpa perlu menunggu DOMContentLoaded karena Vite sudah mengaturnya
console.log("⏳ Mencari tabel dan toast di halaman ini...");

const toast = document.getElementById('realtime-toast');
const message = document.getElementById('toast-message');

if (toast) {
    console.log("🍞 Komponen Toast Ditemukan! Siap mendengarkan Reverb...");
} else {
    console.log("❌ Komponen Toast TIDAK Ditemukan! (Abaikan jika ini bukan halaman Editor/Admin)");
}

if (window.Echo) {
    window.Echo.channel('editor-channel')
        // 1. Ini pendengar lama (Dari Author ke Editor)
        .listen('.new.submission', (e) => {
            console.log("🔔 Sinyal naskah baru masuk dari Author:", e);
            tampilkanToast("Naskah Baru: " + e.article.title);
            perbaruiTabel('tabel-naskah');
        })
        
        // 2. INI PENDENGAR BARU (Dari Reviewer ke Editor)
        .listen('.ReviewSubmitted', (e) => {
            console.log("🔔 REKOMENDASI REVIEWER MASUK:", e);
            
            // Tampilkan pesan khusus hasil keputusan Reviewer di Toast
            tampilkanToast(`Reviewer ${e.reviewerName} memberikan rekomendasi [${e.recommendation}] untuk naskah: ${e.articleTitle}`);
            
            // Otomatis perbarui tabel riwayat review / naskah di halaman detail editor jika sedang dibuka
            perbaruiTabel('tabel-naskah'); 
            perbaruiTabel('tabel-review'); // Sesuaikan dengan ID tabel rekam review Anda
        });
}

// Fungsi pembantu (helper) agar kode app.js Anda rapi dan tidak berulang
function tampilkanToast(pesan) {
    const toast = document.getElementById('realtime-toast');
    const message = document.getElementById('toast-message');
    if (message && toast) {
        message.innerText = pesan;
        toast.classList.remove('translate-y-20', 'opacity-0');
        toast.classList.add('translate-y-0', 'opacity-100');
        setTimeout(() => {
            toast.classList.remove('translate-y-0', 'opacity-100');
            toast.classList.add('translate-y-20', 'opacity-0');
        }, 6000); // 6 detik agar Editor sempat membaca rekomendasi yang agak panjang
    }
}

function perbaruiTabel(idTabel) {
    const tabel = document.getElementById(idTabel);
    if (tabel) {
        fetch(window.location.href)
            .then(res => res.text())
            .then(html => {
                const doc = new DOMParser().parseFromString(html, 'text/html');
                const tabelBaru = doc.getElementById(idTabel);
                if (tabelBaru) {
                    tabel.innerHTML = tabelBaru.innerHTML;
                    console.log(`✅ ${idTabel} berhasil diperbarui secara otomatis!`);
                }
            });
    }
}

// ==========================================
// BLOK REAL-TIME KHUSUS REVIEWER
// ==========================================
const userIdMeta = document.querySelector('meta[name="user-id"]');
const userRoleMeta = document.querySelector('meta[name="user-role"]');

if (userIdMeta && userRoleMeta && window.Echo) {
    const userId = userIdMeta.content;
    const userRole = userRoleMeta.content;

    // Hanya jalankan jika yang login adalah reviewer
    if (userRole === 'reviewer') {
        console.log(`🎧 Reviewer mode aktif! Mendengarkan channel: reviewer-channel.${userId}`);

        window.Echo.channel(`reviewer-channel.${userId}`)
            .listen('.ReviewAssigned', (e) => {
                console.log("🔔 TUGAS BARU MASUK:", e);
                
                // 1. Munculkan Toast Notifikasi
                const toast = document.getElementById('realtime-toast');
                const message = document.getElementById('toast-message');
                
                if(message && toast) {
                    message.innerText = "Tugas Review: " + e.articleTitle;
                    toast.classList.remove('translate-y-20', 'opacity-0');
                    toast.classList.add('translate-y-0', 'opacity-100');
                    
                    setTimeout(() => {
                        toast.classList.remove('translate-y-0', 'opacity-100');
                        toast.classList.add('translate-y-20', 'opacity-0');
                    }, 5000);
                }

                // 2. Perbarui tabel otomatis (Pastikan tabel di halaman tugas reviewer diberi id="tabel-tugas")
                const tabelTugas = document.getElementById('tabel-tugas');
                if (tabelTugas) {
                    fetch(window.location.href)
                        .then(res => res.text())
                        .then(html => {
                            const doc = new DOMParser().parseFromString(html, 'text/html');
                            const tabelBaru = doc.getElementById('tabel-tugas');
                            if (tabelBaru) {
                                tabelTugas.innerHTML = tabelBaru.innerHTML;
                            }
                        });
                }
            });
    }
}

// ==========================================
// BLOK REAL-TIME KHUSUS AUTHOR
// ==========================================
if (userIdMeta && userRoleMeta && window.Echo) {
    const userId = userIdMeta.content;
    const userRole = userRoleMeta.content;

    // Hanya jalankan jika yang login adalah Author
    if (userRole === 'author') {
        console.log(`🎧 Author mode aktif! Mendengarkan pengumuman di: author-channel.${userId}`);

        window.Echo.channel(`author-channel.${userId}`)
            .listen('.ArticleDecisionMade', (e) => {
                console.log("🔔 KEPUTUSAN EDITOR MASUK:", e);
                
                let pesan = `PENGUMUMAN: Naskah "${e.articleTitle}" Anda kini berstatus: ${e.status.toUpperCase()}`;
                
                // Gunakan fungsi tampilkanToast yang sudah kita buat sebelumnya
                if (typeof tampilkanToast === "function") {
                    tampilkanToast(pesan);
                }

                // Perbarui tabel riwayat naskah Author secara otomatis
                // (Pastikan tabel di halaman Author diberi id="tabel-riwayat-author")
                if (typeof perbaruiTabel === "function") {
                    perbaruiTabel('tabel-riwayat-author');
                }
            });
    }
}