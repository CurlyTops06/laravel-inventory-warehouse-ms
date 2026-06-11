import { Head, Link, useForm } from '@inertiajs/react';
import { FormEvent } from 'react';

export default function Create() {
    const { data, setData, post, processing, errors } = useForm({
        name: '',
    });

    function handleSubmit(e: FormEvent) {
        e.preventDefault();
        post('/roles');
    }

    return (
        <>
            <Head title="Create Role" />
            <div className="max-w-md p-6">
                <h1 className="mb-6 text-2xl font-bold">Create New Role</h1>

                <form onSubmit={handleSubmit} className="space-y-4">
                    <div>
                        <label className="block font-medium">Role Name</label>
                        <input
                            type="text"
                            value={data.name}
                            onChange={(e) => setData('name', e.target.value)}
                            className="w-full rounded border p-2"
                            placeholder="Example: Warehouse Manager"
                        />
                        {errors.name && (
                            <p className="text-sm text-red-600">
                                {errors.name}
                            </p>
                        )}
                    </div>

                    <div className="flex gap-4">
                        <button
                            type="submit"
                            disabled={processing}
                            className="rounded bg-blue-600 px-6 py-2 text-white hover:bg-blue-700 disabled:opacity-50"
                        >
                            Save Role
                        </button>
                        <Link
                            href="/roles"
                            className="rounded border px-6 py-2 hover:bg-gray-50 hover:text-black"
                        >
                            Cancel
                        </Link>
                    </div>
                </form>
            </div>
        </>
    );
}
