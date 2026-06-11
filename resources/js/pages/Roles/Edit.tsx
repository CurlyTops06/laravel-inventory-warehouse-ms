import { Head, Link, useForm } from '@inertiajs/react';
import { FormEvent } from 'react';

interface Role {
    id: number;
    name: string;
}

interface Props {
    role: Role;
}

export default function Edit({ role }: Props) {
    const { data, setData, put, processing, errors } = useForm({
        name: role.name,
    });

    function handleSubmit(e: FormEvent) {
        e.preventDefault();
        put(`/roles/${role.id}`);
    }

    return (
        <>
            <Head title={`Edit Role: ${role.name}`} />
            <div className="max-w-md p-6">
                <h1 className="mb-6 text-2xl font-bold">Edit Role</h1>

                <form onSubmit={handleSubmit} className="space-y-4">
                    <div>
                        <label className="block font-medium">Role Name</label>
                        <input
                            type="text"
                            value={data.name}
                            onChange={(e) => setData('name', e.target.value)}
                            className="w-full rounded border p-2"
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
                            Update Role
                        </button>
                        <Link
                            href="/roles"
                            className="rounded border px-6 py-2 hover:bg-gray-50"
                        >
                            Cancel
                        </Link>
                    </div>
                </form>
            </div>
        </>
    );
}
