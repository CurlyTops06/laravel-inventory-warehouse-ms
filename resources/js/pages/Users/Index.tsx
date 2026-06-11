import { Head, Link, router } from '@inertiajs/react';

interface Role {
    name: string;
}

interface User {
    id: number;
    name: string;
    email: string;
    status: string;
    roles: Role[];
}

interface Props {
    users: {
        data: User[];
        links: { url: string | null; label: string; active: boolean }[];
    };
}

export default function Index({ users }: Props) {
    function handleDelete(id: number) {
        if (confirm('Are you sure you want to delete this user?')) {
            router.delete(`/users/${id}`);
        }
    }

    return (
        <>
            <Head title="Users" />
            <div className="p-6">
                <div className="mb-6 flex items-center justify-between">
                    <h1 className="text-2xl font-bold">System Users</h1>
                    <Link
                        href="/users/create"
                        className="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
                    >
                        Create User
                    </Link>
                </div>

                <table className="w-full border-collapse border border-gray-200">
                    <thead>
                        <tr className="">
                            <th className="border p-2 text-left">Name</th>
                            <th className="border p-2 text-left">Email</th>
                            <th className="border p-2 text-left">Role</th>
                            <th className="border p-2 text-left">Status</th>
                            <th className="border p-2 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        {users.data.map((user) => (
                            <tr key={user.id}>
                                <td className="border p-2">{user.name}</td>
                                <td className="border p-2">{user.email}</td>
                                <td className="border p-2">
                                    {user.roles.length > 0 ? (
                                        <span className="rounded bg-indigo-100 px-2 py-1 text-sm text-indigo-800">
                                            {user.roles[0].name}
                                        </span>
                                    ) : (
                                        <span className="text-gray-500">
                                            None
                                        </span>
                                    )}
                                </td>
                                <td className="border p-2">
                                    <span
                                        className={`rounded px-2 py-1 text-sm ${
                                            user.status === 'active'
                                                ? 'bg-green-100 text-green-800'
                                                : user.status === 'suspended'
                                                  ? 'bg-red-100 text-red-800'
                                                  : 'bg-gray-100 text-gray-800'
                                        }`}
                                    >
                                        {user.status}
                                    </span>
                                </td>
                                <td className="space-x-2 border p-2">
                                    <Link
                                        href={`/users/${user.id}/edit`}
                                        className="text-yellow-600 hover:underline"
                                    >
                                        Edit
                                    </Link>
                                    <button
                                        onClick={() => handleDelete(user.id)}
                                        className="text-red-600 hover:underline"
                                    >
                                        Delete
                                    </button>
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>

                {/* Pagination (reusing the same logic from employees) */}
                <div className="mt-4 flex gap-2">
                    {users.links.map((link, index) => (
                        <Link
                            key={index}
                            href={link.url ?? '#'}
                            className={`rounded border px-3 py-1 ${link.active ? 'bg-blue-600 text-white' : 'hover:bg-gray-100'}`}
                            dangerouslySetInnerHTML={{ __html: link.label }}
                        />
                    ))}
                </div>
            </div>
        </>
    );
}
