import { Head, Link, router } from '@inertiajs/react';

interface Role {
    id: number;
    name: string;
}

interface PaginatedRoles {
    data: Role[];
    links: { url: string | null; label: string; active: boolean }[];
}

interface Props {
    roles: PaginatedRoles;
}

export default function Index({ roles }: Props) {
    function handleDelete(id: number) {
        if (
            confirm(
                'Are you sure you want to delete this role? This might affect assigned users.',
            )
        ) {
            router.delete(`/roles/${id}`);
        }
    }

    return (
        <>
            <Head title="Manage Roles" />
            <div className="p-6">
                <div className="mb-6 flex items-center justify-between">
                    <h1 className="text-2xl font-bold">Manage Roles</h1>
                    <Link
                        href="/roles/create"
                        className="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
                    >
                        Create Role
                    </Link>
                </div>

                <table className="w-full border-collapse border border-gray-200">
                    <thead>
                        <tr className="">
                            <th className="border p-2 text-left">ID</th>
                            <th className="border p-2 text-left">Role Name</th>
                            <th className="border p-2 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        {roles.data.map((role) => (
                            <tr key={role.id}>
                                <td className="border p-2">{role.id}</td>
                                <td className="border p-2 font-medium">
                                    {role.name}
                                </td>
                                <td className="space-x-2 border p-2">
                                    <Link
                                        href={`/roles/${role.id}/edit`}
                                        className="text-yellow-600 hover:underline"
                                    >
                                        Edit
                                    </Link>
                                    <button
                                        onClick={() => handleDelete(role.id)}
                                        className="text-red-600 hover:underline"
                                    >
                                        Delete
                                    </button>
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>

                {/* Pagination */}
                <div className="mt-4 flex gap-2">
                    {roles.links.map((link, index) => (
                        <Link
                            key={index}
                            href={link.url ?? '#'}
                            className={`rounded border px-3 py-1 ${
                                link.active
                                    ? 'bg-blue-600 text-white'
                                    : 'hover:bg-gray-100 hover:text-black'
                            }`}
                            dangerouslySetInnerHTML={{ __html: link.label }}
                        />
                    ))}
                </div>
            </div>
        </>
    );
}
