package com.example.my_book.data.api

import com.example.my_book.data.model.ApiResponse
import com.example.my_book.data.model.AuthResponse
import com.example.my_book.data.model.Book
import com.example.my_book.data.model.BookDetailResponse
import okhttp3.MultipartBody
import okhttp3.RequestBody
import retrofit2.Response
import retrofit2.http.*

interface ApiService {

    @FormUrlEncoded
    @POST("api.php")
    suspend fun login(
        @Query("r") action: String = "login",
        @Field("username") username: String,
        @Field("password") password: String
    ): Response<AuthResponse>

    @FormUrlEncoded
    @POST("api.php")
    suspend fun register(
        @Query("r") action: String = "register",
        @FieldMap fields: Map<String, String>
    ): Response<AuthResponse>

    @GET("api.php")
    suspend fun getBooks(
        @Query("r") action: String = "books",
        @Header("Authorization") auth: String?
    ): Response<ApiResponse<List<Book>>>

    @GET("api.php")
    suspend fun getBook(
        @Query("r") action: String = "books",
        @Query("id") id: Int,
        @Header("Authorization") auth: String? = null
    ): Response<BookDetailResponse>

    @Multipart
    @POST("api.php")
    suspend fun createBook(
        @Query("r") action: String = "books.create",
        @Header("Authorization") auth: String? = null,
        @Part("title") title: RequestBody,
        @Part("author") author: RequestBody,
        @Part("description") description: RequestBody?,
        @Part("stock") stock: RequestBody,
        @Part image: MultipartBody.Part? = null
    ): Response<ApiResponse<Book>>

    @Multipart
    @POST("api.php")
    suspend fun updateBook(
        @Query("r") action: String = "books.update",
        @Query("id") id: Int,
        @Header("Authorization") auth: String? = null,
        @Part("title") title: RequestBody,
        @Part("author") author: RequestBody,
        @Part("description") description: RequestBody?,
        @Part("stock") stock: RequestBody,
        @Part image: MultipartBody.Part? = null
    ): Response<ApiResponse<Book>>

    @POST("api.php")
    suspend fun deleteBook(
        @Query("r") action: String = "books.delete",
        @Query("id") id: Int,
        @Header("Authorization") auth: String? = null
    ): Response<ApiResponse<Any>>

}
