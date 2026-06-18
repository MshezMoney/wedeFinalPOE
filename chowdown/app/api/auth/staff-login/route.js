import { authenticateStaff } from '../../../../lib/data';

export async function POST(request) {
  const { staffId, password } = await request.json();
  if (!staffId || !password) {
    return new Response(JSON.stringify({ error: 'Staff ID and password are required.' }), { status: 400 });
  }

  const auth = await authenticateStaff(staffId, password);
  if (!auth) {
    return new Response(JSON.stringify({ error: 'Invalid staff credentials.' }), { status: 401 });
  }

  return new Response(JSON.stringify(auth), { status: 200 });
}
