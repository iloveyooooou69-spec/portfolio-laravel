<x-layout>
    <section>
        <div class="container">
            <h1 class="text-3xl text-center">
                Create Company
            </h1>
            <form action="/save-company" method="post">
                @csrf
                <div class="grid grid-cols-2 gap-5">
                    <div>
                        <label for="name">Enter Company Name</label>
                        <input type="text" name="name" id="name" class="w-full border px-2 py-1">
                    </div>
                    <div>
                        <label for="Email">Enter Company Email</label>
                        <input type="text" name="email" id="Email" class="w-full border px-2 py-1">
                    </div>
                    <div>
                        <label for="Address">Enter Company Address</label>
                        <input type="text" name="address" id="Address" class="w-full border px-2 py-1">
                    </div>
                    <div>
                        <label for="Phone">Enter Company Phone</label>
                        <input type="text" id="phone" name="phone" class="w-full border px-2 py-1">
                    </div>
                    <div class="">
                        <button type="submit" class="bg-blue-700 px-2 py-1 rounded text-white">save record</button>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <section>
        <div class=" container py-10">
            <h1 class="text-3xl text-center">
                All Companies
            </h1>
            <table class="w-full text-center mt-6">
                <thead>
                    <tr class="bg-gray-400">
                        <td class="border py-2">
                            SN
                        </td>
                        <td class="border py-2">
                            Name
                        </td>
                        <td class="border py-2">
                            Email
                        </td>
                        <td class="border py-2">
                            Phone
                        </td>
                        <td class="border py-2">
                            Address
                        </td>
                        <td class="border py-2">
                            Action
                        </td>

                    </tr>
                </thead>
                <tbody>
                    @foreach ($companies as $company)
                        <tr>
                            <td class="border py-2">
                                {{ $company->id }}
                            </td>
                            <td class="border py-2">
                                {{ $company->name }}
                            </td>
                            <td class="border py-2">
                                {{ $company->email }}
                            </td>
                            <td class="border py-2">
                                {{ $company->phone }}
                            </td>
                            <td class="border py-2">
                                {{ $company->address }}
                            </td>
                            <td class="border py-2">
                                <form action="/delete-company/{{ $company->id}}" method="POST">
                                    @csrf
                                    @method("delete")
                                    /delete-company{{ $company->id}}
                                    <button type="submit">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</x-layout>
