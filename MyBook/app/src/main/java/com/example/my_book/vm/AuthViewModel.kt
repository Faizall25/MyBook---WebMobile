package com.example.my_book.vm

import android.content.Context
import androidx.lifecycle.MutableLiveData
import androidx.lifecycle.ViewModel
import androidx.lifecycle.viewModelScope
import com.example.my_book.data.repository.AuthRepository
import com.example.my_book.data.model.AuthData
import kotlinx.coroutines.launch

class AuthViewModel(private val repo: AuthRepository) : ViewModel() {
    val user = MutableLiveData<AuthData?>()
    val loading = MutableLiveData<Boolean>()
    val error = MutableLiveData<String?>()

    fun login(username: String, password: String) = viewModelScope.launch {
        loading.value = true
        val r = repo.login(username, password)

        if (r.isSuccess) user.value = r.getOrNull()
        else error.value = r.exceptionOrNull()?.message

        loading.value = false
    }


    fun register(fields: Map<String, String>) = viewModelScope.launch {
        loading.value = true
        val r = repo.register(fields)

        if (r.isSuccess) user.value = r.getOrNull()
        else error.value = r.exceptionOrNull()?.message

        loading.value = false
    }

}
