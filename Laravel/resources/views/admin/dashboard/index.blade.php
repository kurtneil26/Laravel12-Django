@extends('admin.layouts.master')
@section('contents')
    <!-- Start::page-header -->
    <div class="md:flex block items-center justify-between my-6 page-header-breadcrumb">
        <div>
            <h4 class="mb-0 text-defaulttextcolor font-medium">Hi, welcome back!</h4>
            <p class="-mt-[0.2rem] mb-0 text-textmuted">Sales monitoring dashboard template.</p>
        </div>
    </div>
    <!-- End::page-header -->

    <!-- row -->
    <div class="grid grid-cols-12 gap-x-6">
        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-12 col-span-12">
            <div class="box overflow-hidden sales-box bg-primary-gradient !rounded-sm">
                <div class="px-4 pt-4 pb-2">
                    <div>
                        <h6 class="mb-3 text-[.75rem] font-medium text-fixed-white">TODAY ORDERS</h6>
                    </div>
                    <div class="pb-0 mt-0">
                        <div class="flex">
                            <div>
                                <h4 class="font-bold text-[1.25rem] text-fixed-white">$5,74.12</h4>
                                <p class="mb-0 text-[.75rem] text-fixed-white opacity-[0.7]">Compared to last week
                                </p>
                            </div>
                            <span class="float-end my-auto ms-auto">
                                <i class="fas fa-arrow-circle-up text-fixed-white"></i>
                                <span class="text-fixed-white opacity-[0.7]"> +427</span>
                            </span>
                        </div>
                    </div>
                </div>
                <div id="compositeline" class="!-mb-[2px]"></div>
            </div>
        </div>
        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-12 col-span-12">
            <div class="box  overflow-hidden sales-card bg-danger-gradient !rounded-sm">
                <div class="px-4 pt-4 pb-2">
                    <div>
                        <h6 class="mb-3 text-[.75rem] font-medium text-fixed-white">TODAY EARNINGS</h6>
                    </div>
                    <div class="pb-0 mt-0">
                        <div class="flex">
                            <div>
                                <h4 class="text-[1.25rem] font-bold text-fixed-white">$1,230.17</h4>
                                <p class="mb-0  text-[.75rem] text-fixed-white opacity-[0.7]">Compared to last week
                                </p>
                            </div>
                            <span class="float-end my-auto ms-auto">
                                <i class="fas fa-arrow-circle-down text-fixed-white"></i>
                                <span class="text-fixed-white opacity-[0.7]"> -23.09%</span>
                            </span>
                        </div>
                    </div>
                </div>
                <div id="compositeline2" class="!-mb-[2px]"></div>
            </div>
        </div>
        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-12 col-span-12">
            <div class="box  overflow-hidden sales-card bg-success-gradient !rounded-sm">
                <div class="px-4 pt-4 pb-2">
                    <div>
                        <h6 class="mb-3 text-[.75rem] font-medium text-fixed-white">TOTAL EARNINGS</h6>
                    </div>
                    <div class="pb-0 mt-0">
                        <div class="flex">
                            <div>
                                <h4 class="text-[1.25rem] font-bold text-fixed-white">$7,125.70</h4>
                                <p class="mb-0 text-[.75rem] text-fixed-white opacity-[0.7]">Compared to last week
                                </p>
                            </div>
                            <span class="float-end my-auto ms-auto">
                                <i class="fas fa-arrow-circle-up text-fixed-white"></i>
                                <span class="text-fixed-white opacity-[0.7]"> 52.09%</span>
                            </span>
                        </div>
                    </div>
                </div>
                <div id="compositeline3" class="!-mb-[2px]"></div>
            </div>
        </div>
        <div class="xl:col-span-3 lg:col-span-6 md:col-span-6 sm:col-span-12 col-span-12">
            <div class="box  overflow-hidden sales-card bg-warning-gradient !rounded-sm">
                <div class="px-4 pt-4 pb-2">
                    <div>
                        <h6 class="mb-3 text-[.75rem] font-medium text-fixed-white">PRODUCT SOLD</h6>
                    </div>
                    <div class="pb-0 mt-0">
                        <div class="flex">
                            <div>
                                <h4 class="text-[1.25rem] font-bold text-fixed-white">$4,820.50</h4>
                                <p class="mb-0 text-[.75rem] text-fixed-white opacity-[0.7]">Compared to last week
                                </p>
                            </div>
                            <span class="float-end my-auto ms-auto">
                                <i class="fas fa-arrow-circle-down text-fixed-white"></i>
                                <span class="text-fixed-white opacity-[0.7]"> -152.3</span>
                            </span>
                        </div>
                    </div>
                </div>
                <div id="compositeline4" class="!-mb-[2px]"></div>
            </div>
        </div>
    </div>
    <!-- row closed -->

    <!-- Loan Applications Report Table -->
    <div class="container mx-auto px-3 py-4">
        <div class="bg-white dark:bg-gray-700 rounded-lg shadow-lg border-0 transition-colors duration-300">
            <!-- Header -->
            <div
                class="bg-white dark:bg-gray-700 border-b-2 border-gray-200 dark:border-gray-600 flex justify-between items-center py-3 px-4 transition-colors duration-300">
                <h1 class="text-2xl font-bold mb-0 text-gray-900 dark:text-white">Sales Report </h1>
            </div>

            <!-- Filters -->
            <div class="bg-gray-100 dark:bg-gray-600 p-4 transition-colors duration-300">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                    <div>
                        <label for="yearFilter"
                            class="block text-sm font-semibold mb-2 text-gray-900 dark:text-white">Year</label>
                        <select id="yearFilter" name="year"
                            class="w-full px-3 py-2 rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-500 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">All Years</option>
                            <option value="2022">2022</option>
                            <option value="2023">2023</option>
                            <option value="2024">2024</option>


                        </select>
                    </div>

                    <div>
                        <label for="monthFilter"
                            class="block text-sm font-semibold mb-2 text-gray-900 dark:text-white">Month</label>
                        <select id="monthFilter" name="month"
                            class="w-full px-3 py-2 rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-500 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">All Months</option>
                            <option value="01">January</option>
                            <option value="02">February</option>
                            <option value="03">March</option>
                            <option value="04">April</option>
                            <option value="05">May</option>
                            <option value="06">June</option>
                            <option value="07">July</option>
                            <option value="08">August</option>
                            <option value="09">September</option>
                            <option value="10">October</option>
                            <option value="11">November</option>
                            <option value="12">December</option>
                        </select>
                    </div>

                    <div>
                        <label for="loanTypeFilter"
                            class="block text-sm font-semibold mb-2 text-gray-900 dark:text-white">Loan Type</label>
                        <select id="loanTypeFilter" name="loan_type"
                            class="w-full px-3 py-2 rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-500 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">All Loan Types</option>
                            <option value="Regular">Regular Loan</option>
                            <option value="Emergency">Emergency Loan</option>
                        </select>
                    </div>

                    <div class="flex items-end">
                        <button type="button"
                            class="w-full bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 text-white font-medium py-2 px-4 rounded flex items-center justify-center gap-2 transition-colors duration-200">
                            <i class="fas fa-filter"></i>
                            Apply Filters
                        </button>
                    </div>
                </div>
            </div>

            <!-- Loading State -->
            @if ($loading ?? false)
                <div class="text-center py-12">
                    <div class="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
                    <p class="mt-3 text-gray-600 dark:text-gray-300">Loading applications...</p>
                </div>
            @else
                <!-- Table -->
                <div class="overflow-x-auto bg-white dark:bg-gray-600 transition-colors duration-300">
                    <table
                        class="w-full bg-white dark:bg-gray-600 text-gray-900 dark:text-white transition-colors duration-300"
                        id="reportTable">
                        <thead class="bg-gray-100 dark:bg-gray-600 border-b border-gray-200 dark:border-gray-500">
                            <tr>
                                <th class="px-3 py-3 text-left font-bold text-gray-900 dark:text-white">Application ID</th>
                                <th class="px-3 py-3 text-left font-bold text-gray-900 dark:text-white">Applicant Name</th>
                                <th class="px-3 py-3 text-left font-bold text-gray-900 dark:text-white">Loan Type</th>
                                <th class="px-3 py-3 text-left font-bold text-gray-900 dark:text-white">Amount</th>
                                <th class="px-3 py-3 text-left font-bold text-gray-900 dark:text-white">Application Date
                                </th>
                                <th class="px-3 py-3 text-left font-bold text-gray-900 dark:text-white">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-500">

                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-500 transition-colors duration-200">
                                <td class="px-3 py-3 text-gray-900 dark:text-white">SMWMC-122501</td>
                                <td class="px-3 py-3 text-gray-900 dark:text-white">Kurt Neil C. Nacua</td>
                                <td class="px-3 py-3 text-gray-900 dark:text-white">Regular Loan</td>
                                <td class="px-3 py-3 text-gray-900 dark:text-white">₱ 10,000.00</td>
                                <td class="px-3 py-3 text-gray-900 dark:text-white">January 01, 2023</td>
                                <td class="px-3 py-3"><span
                                        class="px-2 py-1 rounded text-sm font-medium bg-green-500 dark:bg-green-600 text-white">Released</span>

                                </td>
                            </tr>
                            {{-- <tr>
                                <td colspan="6" class="px-3 py-8 text-center text-gray-500 dark:text-gray-300">No
                                    applications found</td>
                            </tr> --}}
                        </tbody>
                        <tfoot class="bg-gray-100 dark:bg-gray-600 border-t-2 border-gray-300 dark:border-gray-500">
                            <tr>
                                <td colspan="3" class="px-3 py-3 text-right font-bold text-gray-900 dark:text-white">
                                    Total Amount:</td>
                                <td colspan="3" class="px-3 py-3 font-bold text-gray-900 dark:text-white">
                                    <span>₱ 10,000.00</span>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
