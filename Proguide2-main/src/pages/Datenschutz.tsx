import React, { useEffect, useState } from 'react';
import ContactForm from '../components/ContactForm';
import PageHero from '../components/PageHero';

const Datenschutz: React.FC = () => {
  const [content, setContent] = useState('');
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    fetch('/api/v1/pages/datenschutz')
      .then((res) => res.json())
      .then((json) => {
        const data = json.data ?? json;
        setContent(data.content ?? '');
      })
      .catch(() => setContent(''))
      .finally(() => setLoading(false));
  }, []);

  return (
    <div className="min-h-screen bg-white font-sans">
      <PageHero title="Datenschutz" />
      <section className="mx-auto max-w-3xl px-6 py-20 md:py-28">
        {loading ? (
          <p className="text-center text-slate-500">Laden…</p>
        ) : content ? (
          <div
            className="text-gray-600 leading-relaxed font-['Amiko'] [&_h2]:mt-8 [&_h2]:mb-4 [&_h2]:text-2xl [&_h2]:font-bold [&_h2]:text-[#04264D] [&_p]:mb-4"
            dangerouslySetInnerHTML={{ __html: content }}
          />
        ) : (
          <p className="text-center text-slate-500">Inhalt nicht verfügbar.</p>
        )}
      </section>
      <section className="relative bg-[#04264D] py-20 text-white">
        <div className="mx-auto max-w-7xl px-6">
          <ContactForm />
        </div>
      </section>
    </div>
  );
};

export default Datenschutz;