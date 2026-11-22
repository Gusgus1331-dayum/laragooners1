<?php

namespace App\Controllers;

/**
 * Controller Profile
 * Praktikum Pemrograman Framework - Pertemuan 1
 * @author [Nama Lu]
 */
class Profile extends BaseController
{
    public function index()
    {
        return '
        <!DOCTYPE html>
        <html lang="id">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Profile - Praktikum Framework</title>
            <style>
                * {
                    margin: 0;
                    padding: 0;
                    box-sizing: border-box;
                }
                body {
                    font-family: "Segoe UI", Tahoma, sans-serif;
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    min-height: 100vh;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    padding: 20px;
                    color: #333;
                }
                .card {
                    background: #ffffff;
                    border-radius: 20px;
                    padding: 50px 40px;
                    max-width: 700px;
                    width: 100%;
                    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.2);
                    text-align: center;
                }
                .badge {
                    display: inline-block;
                    background: #eef2ff;
                    color: #667eea;
                    font-size: 13px;
                    font-weight: 600;
                    padding: 6px 14px;
                    border-radius: 20px;
                    margin-bottom: 20px;
                    letter-spacing: 0.5px;
                }
                h1 {
                    font-size: 32px;
                    color: #1a1a2e;
                    margin-bottom: 8px;
                    line-height: 1.3;
                }
                h2 {
                    font-size: 18px;
                    color: #667eea;
                    font-weight: 500;
                    margin-bottom: 25px;
                }
                p {
                    font-size: 15px;
                    line-height: 1.7;
                    color: #555;
                    margin-bottom: 15px;
                }
                .divider {
                    width: 60px;
                    height: 4px;
                    background: linear-gradient(90deg, #667eea, #764ba2);
                    border-radius: 2px;
                    margin: 25px auto;
                }
                .info {
                    background: #f8f9ff;
                    border-radius: 12px;
                    padding: 20px;
                    margin-top: 20px;
                    font-size: 14px;
                }
                .info strong {
                    color: #1a1a2e;
                }
                .footer {
                    margin-top: 25px;
                    font-size: 13px;
                    color: #999;
                }
            </style>
        </head>
        <body>
            <div class="card">
                <span class="badge">PERTEMUAN 1</span>

                <h1>Praktikum Pemrograman Framework</h1>
                <h2>CodeIgniter 4 - Pertemuan Pertama</h2>

                <div class="divider"></div>

                <p>
                    Halo! Ini halaman pertama yang saya bikin pakai framework CodeIgniter 4.
                    Sebelumnya saya cuman memakai css,html,js , jadi sekarang belajar pake
                    framework yang lebih terstruktur.
                </p>

                <p>
                    CodeIgniter 4 ini punya arsitektur MVC (Model-View-Controller),
                    jadi kode kita lebih rapi dan gampang di-maintain ke depannya.
                    Framework ini ringan, cepet, dan dokumentasinya lengkap banget.
                </p>

                <div class="info">
                    <p><strong>Nama:</strong> ROBI MAULANA</p>
                    <p><strong>NIM:</strong> C2455201095</p>
                    <p><strong>Kelas:</strong> TI-C</p>
                    <p><strong>Mata Kuliah:</strong>Pemrograman Framework</p>
                </div>

                <p class="footer">
                    Dibuat sebagai latihan mandiri &mdash; Semester V, 2026
                </p>
            </div>
        </body>
        </html>
        ';
    }
}
