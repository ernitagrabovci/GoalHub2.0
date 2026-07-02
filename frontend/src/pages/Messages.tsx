import { useEffect, useState } from "react";
import { Mail, Trash2 } from "lucide-react";
import api from "@/lib/api";

interface ContactMessage {
  id: number;
  name: string;
  email: string;
  subject: string;
  message: string;
  created_at: string;
}

export default function Messages() {
  const [messages, setMessages] = useState<ContactMessage[]>([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    api.get("/contacts")
      .then(({ data }) => setMessages(data.messages))
      .catch(() => {})
      .finally(() => setLoading(false));
  }, []);

  if (loading) {
    return (
      <div className="min-h-screen bg-[#091413] flex items-center justify-center">
        <p className="text-[#408A71]">Loading...</p>
      </div>
    );
  }

  return (
    <div className="min-h-screen bg-[#091413] px-6 py-16">
      <div className="max-w-4xl mx-auto">
        <div className="flex items-center gap-3 mb-8">
          <Mail className="w-6 h-6 text-[#B0E4CC]" />
          <h1 className="text-2xl font-bold text-[#B0E4CC] lowercase">messages</h1>
          <span className="text-sm text-[#408A71]">({messages.length})</span>
        </div>

        {messages.length === 0 ? (
          <p className="text-[#408A71]/60 text-center py-20">No messages yet.</p>
        ) : (
          <div className="space-y-4">
            {messages.map((msg) => (
              <div
                key={msg.id}
                className="bg-[#0D1F1C] border border-[#285A48] rounded-xl p-5"
              >
                <div className="flex items-start justify-between gap-4">
                  <div className="flex-1 min-w-0">
                    <div className="flex items-center gap-3 text-sm">
                      <span className="font-medium text-[#B0E4CC]">{msg.name}</span>
                      <span className="text-[#408A71]/60">·</span>
                      <span className="text-[#408A71]">{msg.email}</span>
                      <span className="text-[#408A71]/40 text-xs ml-auto">
                        {new Date(msg.created_at).toLocaleDateString()}
                      </span>
                    </div>
                    <p className="text-[#B0E4CC]/80 font-medium mt-2">{msg.subject}</p>
                    <p className="text-[#408A71] text-sm mt-1 whitespace-pre-wrap">{msg.message}</p>
                  </div>
                </div>
              </div>
            ))}
          </div>
        )}
      </div>
    </div>
  );
}
