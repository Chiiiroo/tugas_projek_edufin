import React, { useState } from 'react';
import { Head, Link } from '@inertiajs/react';
import { Toaster, toast } from 'react-hot-toast'; // Opsional untuk notifikasi keren

export default function Dashboard() {
    // State untuk kontrol Saldo (Show/Hide)
    const [saldoVisible, setSaldoVisible] = useState(true);
    const saldoAsli = "Rp. 250.000";
    const saldoHidden = "Rp. •••••••";

    // Fungsi Salni (Clipboard)
    const copyToClipboard = (text, label) => {
        navigator.clipboard.writeText(text);
        alert(`${label} berhasil disalin!`); 
    };

    return (
        <div className="bg-[#0f172a] text-white font-sans min-h-screen flex">
            <Head title="Dashboard - EDUFIN" />
            
            {/* SIDEBAR */}
            <aside className="w-64 bg-[#1e293b] flex flex-col p-6 border-r border-slate-700">
                <div className="flex items-center gap-2 mb-10">
                    <span className="text-xl font-bold tracking-widest uppercase text-white">EDUFIN</span>
                </div>
                <nav className="flex-grow space-y-4">
                    <p className="text-slate-400 text-[10px] uppercase font-bold tracking-widest">Menu</p>
                    <Link href="/dashboard" className="flex items-center gap-3 bg-slate-700/50 p-3 rounded-xl border border-slate-600 shadow-lg">
                        <i className="fa-solid fa-house"></i> Dashboard
                    </Link>
                    <Link href="/dompet" className="flex items-center gap-3 p-3 text-slate-400 hover:text-white transition">
                        <i className="fa-solid fa-wallet"></i> Dompet
                    </Link>
                </nav>
            </aside>

            {/* MAIN CONTENT */}
            <main className="flex-grow p-8 grid grid-cols-12 gap-8">
                <div className="col-span-8 space-y-8">
                    <h2 className="text-2xl font-bold mb-6">Dompet Kamu</h2>
                    
                    {/* CARD SALDO */}
                    <div className="bg-gradient-to-r from-blue-600 to-indigo-800 rounded-[40px] p-8 shadow-2xl relative">
                        <div className="flex justify-between items-start mb-10">
                            <div className="flex gap-2">
                                <div className="w-10 h-10 bg-white/20 rounded-full"></div>
                                <div className="w-10 h-10 bg-white/10 rounded-full -ml-6"></div>
                            </div>
                            <div className="flex items-center gap-3 bg-white/10 py-2 px-4 rounded-full border border-white/20">
                                <p className="text-2xl tracking-[0.2em] font-mono">629839029182</p>
                                <button onClick={() => copyToClipboard('629839029182', 'Rekening')}>
                                    <i className="fa-regular fa-copy text-xl"></i>
                                </button>
                            </div>
                        </div>

                        <p className="text-xl mb-2 opacity-80">Total Saldo</p>
                        <div className="flex items-center gap-4">
                            <h3 className="text-4xl font-bold">
                                {saldoVisible ? saldoAsli : saldoHidden}
                            </h3>
                            <button onClick={() => setSaldoVisible(!saldoVisible)}>
                                <i className={`fa-regular ${saldoVisible ? 'fa-eye-slash' : 'fa-eye'} opacity-60`}></i>
                            </button>
                        </div>
                    </div>

                    {/* TAGIHAN */}
                    <h2 className="text-2xl font-bold mb-6">Pemberitahuan Tagihan</h2>
                    <div className="grid grid-cols-2 gap-4">
                        <div className="bg-slate-800 p-5 rounded-2xl flex items-center gap-4 border border-slate-700">
                            <div className="bg-green-600/20 p-4 rounded-xl text-green-500 text-xl"><i className="fa-solid fa-file-invoice"></i></div>
                            <div className="flex-grow">
                                <p className="text-xs font-bold uppercase text-green-400">Tagihan SPP - Lunas</p>
                                <p className="text-[10px] text-slate-400">Febuari</p>
                            </div>
                        </div>
                    </div>
                </div>

                {/* BIODATA */}
                <div className="col-span-4">
                    <h2 className="text-2xl font-bold mb-6">Biodata Kamu</h2>
                    <div className="bg-slate-800 rounded-[40px] overflow-hidden border border-slate-700 text-center pb-10">
                        <div className="h-28 bg-gradient-to-b from-blue-900 to-slate-800"></div>
                        <div className="w-32 h-32 bg-slate-700 rounded-full mx-auto -mt-16 border-4 border-slate-800 flex items-center justify-center mb-6">
                            <i className="fa-solid fa-user text-5xl"></i>
                        </div>
                        <h3 className="text-2xl font-bold">Fernanda Ichiro</h3>
                        <p className="text-slate-400 text-sm mb-8">Universitas Brawijaya</p>
                        <div className="px-8 space-y-4">
                            <div className="border-t border-slate-700 pt-6">
                                <p className="text-[10px] text-slate-500 uppercase font-bold tracking-[0.2em] mb-2">NISN</p>
                                <div className="flex justify-center items-center gap-3">
                                    <p className="text-xl font-mono tracking-widest">0091913711</p>
                                    <button onClick={() => copyToClipboard('0091913711', 'NISN')}>
                                        <i className="fa-regular fa-copy text-lg opacity-60"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    );
}