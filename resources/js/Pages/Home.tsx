type HomeProps = {
    databaseAvailable: boolean;
};

export default function Home({ databaseAvailable }: HomeProps) {
    return (
        <main className="mx-auto flex min-h-screen max-w-3xl flex-col justify-center px-4 py-12 sm:px-8">
            <h1 className="text-3xl font-semibold tracking-tight text-slate-900 sm:text-5xl">DevRoadmap Hub</h1>
            <p className="mt-4 text-base text-slate-600 sm:text-lg">
                A learning platform for developers: roadmap, lessons and interview preparation.
            </p>
            <p role="status" className="mt-8 flex items-center gap-3 text-base text-slate-900">
                <span
                    aria-hidden="true"
                    className={`size-3 shrink-0 rounded-full ${databaseAvailable ? 'bg-emerald-600' : 'bg-red-600'}`}
                />
                {databaseAvailable ? 'Database is available' : 'Database is unavailable. Please try again later.'}
            </p>
        </main>
    );
}
