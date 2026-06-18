import { authenticateCustomer } from '../../../../lib/data';

export async function POST(request) {
  const { email, password } = await request.json();
  if (!email || !password) {
    return new Response(JSON.stringify({ error: 'Email and password are required.' }), { status: 400 });
  }

  const auth = await authenticateCustomer(email, password);
  if (!auth) {
    return new Response(JSON.stringify({ error: 'Invalid email or password.' }), { status: 401 });
  }

  return new Response(JSON.stringify(auth), { status: 200 });
}
