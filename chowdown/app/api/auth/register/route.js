import { createCustomer } from '../../../../lib/data';

export async function POST(request) {
  const body = await request.json();
  const { name, email, whatsapp, password } = body;

  if (!name || !email || !whatsapp || !password) {
    return new Response(JSON.stringify({ error: 'Missing required fields.' }), { status: 400 });
  }

  try {
    const result = await createCustomer({ name, email, whatsapp, password });
    return new Response(JSON.stringify(result), { status: 201 });
  } catch (error) {
    return new Response(JSON.stringify({ error: error.message }), { status: 400 });
  }
}
