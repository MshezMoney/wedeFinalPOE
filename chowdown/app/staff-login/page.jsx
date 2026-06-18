'use client';

import { useState } from 'react';
import { useRouter } from 'next/navigation';
import Link from 'next/link';

export default function StaffLoginPage() {
  const router = useRouter();
  const [form, setForm] = useState({ staffId: '', password: '' });
  const [message, setMessage] = useState('');
  const [busy, setBusy] = useState(false);

  const handleChange = (field) => (event) => {
    setForm((prev) => ({ ...prev, [field]: event.target.value }));
  };

  const submit = async (event) => {
    event.preventDefault();
    setBusy(true);
    setMessage('');

    const response = await fetch('/api/auth/staff-login', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(form)
    });

    const json = await response.json();
    setBusy(false);

    if (response.ok) {
      window.localStorage.setItem('chowdownToken', json.token);
      router.push('/staff');
    } else {
      setMessage(json.error || 'Staff access denied.');
    }
  };

  return (
    <main className="min-h-screen bg-surface px-6 py-10 text-white sm:px-10">
      <div className="mx-auto max-w-3xl rounded-[36px] border border-white/10 bg-panel/90 p-8 shadow-panel backdrop-blur-xl">
        <div className="mb-8 flex flex-col gap-4">
          <span className="text-xs uppercase tracking-[0.35em] text-accent">STAFF ACCESS PORTAL</span>
          <h1 className="text-4xl font-black uppercase tracking-[-0.05em] text-white">Admin stock management login.</h1>
          <p className="max-w-2xl text-sm leading-7 text-white/70">Enter your CHOW_STAFF_ID and password to manage inventory, view stock alerts, and run supply analytics.</p>
        </div>

        <form className="space-y-6" onSubmit={submit}>
          <label className="block text-sm font-semibold text-white/80">
            <span className="mb-2 block uppercase tracking-[0.25em] text-white/60">CHOW_STAFF_ID</span>
            <input
              required
              type="text"
              value={form.staffId}
              onChange={handleChange('staffId')}
              placeholder="CHOW_STAFF_ID"
              className="w-full rounded-3xl border border-white/10 bg-black/40 px-5 py-4 text-white outline-none transition focus:border-accent focus:ring-2 focus:ring-accent/20"
            />
          </label>
          <label className="block text-sm font-semibold text-white/80">
            <span className="mb-2 block uppercase tracking-[0.25em] text-white/60">Password</span>
            <input
              required
              type="password"
              value={form.password}
              onChange={handleChange('password')}
              placeholder="Enter password"
              className="w-full rounded-3xl border border-white/10 bg-black/40 px-5 py-4 text-white outline-none transition focus:border-accent focus:ring-2 focus:ring-accent/20"
            />
          </label>

          {message ? <p className="rounded-3xl bg-[#7C2D2D] px-5 py-4 text-sm text-peach">{message}</p> : null}

          <button type="submit" disabled={busy} className="glow-button inline-flex w-full items-center justify-center rounded-full bg-accent px-6 py-4 text-sm font-semibold uppercase tracking-[0.25em] text-surface transition hover:bg-[#95d83a] disabled:cursor-not-allowed disabled:opacity-60">
            {busy ? 'AUTHENTICATING...' : 'ENTER PORTAL'}
          </button>
        </form>

        <div className="mt-6 border-t border-white/10 pt-6 text-sm text-white/70">
          Need a customer account?{' '}
          <Link href="/register" className="text-accent hover:text-white">Register here</Link>.
        </div>
      </div>
    </main>
  );
}
